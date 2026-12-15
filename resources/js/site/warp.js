/**
 * Camada recortada (PNG com transparência) deformada na GPU.
 * Só a camada se move: o fundo da cena fica parado por baixo.
 *
 * mode 0 = planta: balanço suave, mais forte nas pontas das folhas e zero no vaso
 * mode 1 = pug: a cabeça gira/inclina e o pescoço curva junto (peso vai a zero no corpo)
 * mode 2 = piscar: a pálpebra superior desce sobre o olho (recorte do rosto 80x36)
 * mode 3 = digitar: cada dedo afunda na tecla separadamente (recorte da mão 70x52)
 *
 * Nos modos 2 e 3 o recorte é idêntico ao fundo e o deslocamento é zero nas bordas,
 * então não existe "emenda": em repouso a camada é invisível.
 */
const VS = `attribute vec2 a;varying vec2 v;void main(){v=a;gl_Position=vec4(a*2.-1.,0.,1.);}`;

const FS = `precision highp float;
varying vec2 v;
uniform sampler2D tex;
uniform vec2 size;   // tamanho da textura em px
uniform float pad;   // margem em volta da textura
uniform int mode;
uniform float t;
uniform vec4 p;      // planta: amp, gust, base(y), seed | pug: angle(rad), tx, ty, -
uniform vec4 q;      // pug: pivô x, pivô y, y do pescoço (peso 0), y da cabeça (peso 1, menor que o anterior)

vec4 smp(vec2 px){
  vec2 uv = px / size;
  if (uv.x < 0. || uv.y < 0. || uv.x > 1. || uv.y > 1.) return vec4(0.);
  return texture2D(tex, uv);
}

// some suavemente nas bordas (modos 2 e 3), evitando qualquer emenda com o fundo
float border(vec2 px){
  vec2 e = min(px, size - px);
  return smoothstep(0., 3., min(e.x, e.y));
}


void main(){
  vec2 full = size + 2. * pad;
  vec2 px = vec2(v.x, 1. - v.y) * full - pad;
  vec2 s = px;
  if (mode == 0) {
    float w = pow(clamp((p.z - px.y) / p.z, 0., 1.), 1.5);
    float tt = t + p.w;
    float sway = 0.7 * sin(tt * 1.1 - px.y * 0.012 + px.x * 0.008)
               + 0.3 * sin(tt * 2.6 + px.y * 0.028 - px.x * 0.021);
    float gust = p.y * sin(tt * 3.4 - px.y * 0.02 + px.x * 0.01);
    s.x -= p.x * w * (sway + gust);
    s.y -= p.x * 0.35 * w * sin(tt * 1.7 + px.x * 0.035 + px.y * 0.01);
  } else if (mode == 2) {
    // p.x = quanto o olho está fechado (0..1)
    vec2 eyes[2]; eyes[0] = vec2(23.5, 19.); eyes[1] = vec2(60., 19.);
    float hw[2]; hw[0] = 9.5; hw[1] = 10.5;
    float top = 15.5, bot = 21.5;
    float lash = 0.;
    float lid = 0.;   // 0 = olho original, 1 = pele da pálpebra
    float g = 0.;     // posição dentro da pálpebra (0 no vinco, 1 na borda)
    for (int i = 0; i < 2; i++) {
      float u = (px.x - eyes[i].x) / hw[i];
      float kx = clamp(1. - u * u, 0., 1.);
      // borda curva suave: desce mais no centro do olho
      float edge = top + (bot - top) * p.x * (.55 + .45 * kx);
      float a = (1. - smoothstep(edge - .45, edge + .45, px.y))   // borda inferior
              * smoothstep(top - 1.2, top + 1.2, px.y)            // funde no vinco
              * smoothstep(0., .3, kx)                            // funde nos cantos
              * smoothstep(0., .08, p.x);                         // some com o olho aberto
      if (a > lid) { lid = a; g = clamp((px.y - top) / max(edge - top, .5), 0., 1.); }
      // cílios: linha escura que acompanha a borda
      lash = max(lash, .55 * p.x * smoothstep(0., .3, kx) * exp(-(px.y - edge) * (px.y - edge) / .6));
    }
    // pele da pálpebra: a faixa logo acima do olho é "esticada" para baixo
    // e misturada com a pele abaixo do olho, para não ficar chapada
    vec4 band = smp(vec2(px.x, top - 1.6 + g * 1.2));
    vec4 cheek = smp(vec2(px.x, bot + 3.5));
    vec4 skin = mix(band, cheek, .25 + .35 * g);
    vec4 c = mix(smp(px), skin, lid);
    c.rgb = mix(c.rgb, vec3(.17, .1, .07) * c.a, lash);
    gl_FragColor = c * border(px);
    return;
  } else if (mode == 3) {
    // p = pressão de 4 dedos (0..1), q.xy = leve deslocamento da mão
    vec2 f[4]; f[0] = vec2(25., 13.); f[1] = vec2(23., 22.); f[2] = vec2(25., 32.); f[3] = vec2(29., 40.);
    float pr[4]; pr[0] = p.x; pr[1] = p.y; pr[2] = p.z; pr[3] = p.w;
    vec2 d = vec2(0.);
    for (int i = 0; i < 4; i++) {
      vec2 r = (px - f[i]) / vec2(11., 4.2);
      d += pr[i] * exp(-dot(r, r)) * vec2(-.5, 1.7);
    }
    vec2 rh = (px - vec2(32., 26.)) / vec2(24., 20.);
    d += q.xy * exp(-dot(rh, rh) * 1.5);
    gl_FragColor = smp(px - d) * border(px);
    return;
  } else {
    float w = 1. - smoothstep(q.w, q.z, px.y);
    float an = -p.x * w;
    vec2 d = px - vec2(p.y, p.z) * w - q.xy;
    s = q.xy + vec2(cos(an) * d.x - sin(an) * d.y, sin(an) * d.x + cos(an) * d.y);
  }
  gl_FragColor = smp(s);
}`;

export function createWarp(canvas, { src, x, y, w, h, pad = 10, mode = 0, scale = 2 }) {
    const gl = canvas.getContext('webgl', { premultipliedAlpha: true, alpha: true, antialias: false });
    if (!gl) return null;

    Object.assign(canvas.style, { left: `${x - pad}px`, top: `${y - pad}px`, width: `${w + pad * 2}px`, height: `${h + pad * 2}px` });
    canvas.width = (w + pad * 2) * scale;
    canvas.height = (h + pad * 2) * scale;

    const sh = (type, code) => {
        const s = gl.createShader(type);
        gl.shaderSource(s, code);
        gl.compileShader(s);
        if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) console.error('[warp] shader:', gl.getShaderInfoLog(s));
        return s;
    };
    const pr = gl.createProgram();
    gl.attachShader(pr, sh(gl.VERTEX_SHADER, VS));
    gl.attachShader(pr, sh(gl.FRAGMENT_SHADER, FS));
    gl.linkProgram(pr);
    if (!gl.getProgramParameter(pr, gl.LINK_STATUS)) return null;
    gl.useProgram(pr);

    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([0, 0, 1, 0, 0, 1, 0, 1, 1, 0, 1, 1]), gl.STATIC_DRAW);
    const loc = gl.getAttribLocation(pr, 'a');
    gl.enableVertexAttribArray(loc);
    gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);

    const u = (n) => gl.getUniformLocation(pr, n);
    const U = { size: u('size'), pad: u('pad'), mode: u('mode'), t: u('t'), p: u('p'), q: u('q') };
    gl.uniform2f(U.size, w, h);
    gl.uniform1f(U.pad, pad);
    gl.uniform1i(U.mode, mode);
    gl.enable(gl.BLEND);
    gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);

    let ready = false;
    const img = new Image();
    img.onload = () => {
        const tx = gl.createTexture();
        gl.bindTexture(gl.TEXTURE_2D, tx);
        gl.pixelStorei(gl.UNPACK_PREMULTIPLY_ALPHA_WEBGL, true);
        gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, img);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
        ready = true;
    };
    img.src = src;

    return {
        get ready() { return ready; },
        draw(t, p = [0, 0, 0, 0], q = [0, 0, 0, 0]) {
            if (!ready) return false;
            gl.viewport(0, 0, canvas.width, canvas.height);
            gl.clearColor(0, 0, 0, 0);
            gl.clear(gl.COLOR_BUFFER_BIT);
            gl.uniform1f(U.t, t);
            gl.uniform4f(U.p, ...p);
            gl.uniform4f(U.q, ...q);
            gl.drawArrays(gl.TRIANGLES, 0, 6);
            return true;
        },
    };
}
