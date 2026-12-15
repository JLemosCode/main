"""
Gera as camadas animadas da cena a partir de tools/scene/source.jpg (1344x756).
Uso:  pip install rembg onnxruntime opencv-python pillow numpy
      python tools/scene/make_layers.py
As coordenadas abaixo são da imagem original; se trocar a imagem, ajuste-as.
Saída: public/images/scene e public/images/seed
"""
import os
os.chdir(os.path.dirname(os.path.abspath(__file__)))
from rembg import remove, new_session
from PIL import Image as _I
_s = new_session('isnet-general-use')
_im = _I.open('source.jpg')
for _k, _r in {'plant': (0, 150, 225, 478), 'hang': (1125, 15, 1275, 300), 'dog': (1040, 420, 1215, 560)}.items():
    remove(_im.crop(_r), session=_s).save(f'rb_{_k}.png')
import os, cv2, numpy as np
from PIL import Image,ImageFilter,ImageDraw
src=np.array(Image.open('source.jpg').convert('RGB'));H,W=src.shape[:2]
O='out/'
os.makedirs(O, exist_ok=True)
# ---------- cabeça do pug ----------
dr=(1040,420,1215,560)
dog=np.array(Image.open('rb_dog.png'))
a=dog[...,3].astype(float)
h=a.shape[0]; ys=np.arange(h)[:,None]+dr[1]
fade=np.clip((548-ys)/22,0,1)          # dissolve o pescoço
a=a*fade
dog[...,3]=a.astype(np.uint8)
# usa os pixels originais (rembg pode alterar cor)
dog[...,:3]=src[dr[1]:dr[3],dr[0]:dr[2]]
Image.fromarray(dog).save(O+'dog-head.png')
# base: inpaint atrás da cabeça
m=np.zeros((H,W),np.uint8)
mm=(np.array(Image.open('rb_dog.png'))[...,3]>40).astype(np.uint8)*255
mm[(np.arange(mm.shape[0])+dr[1])>540,:]=0
m[dr[1]:dr[3],dr[0]:dr[2]]=mm
m=cv2.dilate(m,np.ones((9,9),np.uint8))
bgr=cv2.cvtColor(src,cv2.COLOR_RGB2BGR)
base=cv2.inpaint(bgr,m,9,cv2.INPAINT_TELEA)
cv2.imwrite(O+'scene.jpg',base,[cv2.IMWRITE_JPEG_QUALITY,93])
cv2.imwrite(O+'scene-original.jpg',bgr,[cv2.IMWRITE_JPEG_QUALITY,93])
# ---------- máscaras suaves para o vento ----------
def softmask(rect,alpha_png,lo,hi,dil,blur):
    x0,y0,x1,y1=rect
    al=np.array(Image.open(alpha_png))[...,3].astype(float)
    n=np.clip((al-lo)/(hi-lo),0,1)
    n=cv2.dilate(n,np.ones((dil,dil)))
    n=cv2.GaussianBlur(n,(0,0),blur)
    n=np.clip(n*1.6,0,1)
    return (n*255).astype(np.uint8)
pm=softmask((0,150,225,478),'rb_plant.png',30,140,9,6)
pm[-14:,:]=(pm[-14:,:]*np.linspace(1,0,14)[:,None]).astype(np.uint8)
Image.fromarray(pm).save(O+'wind-plant.png')
hm=softmask((1125,15,1275,300),'rb_hang.png',20,140,11,6)
Image.fromarray(hm).save(O+'wind-hang.png')
# ---------- olhos fechados ----------
def closed(cx,cy,w,hgt):
    x0,y0=cx-w//2-3,cy-hgt//2-4; x1,y1=cx+w//2+3,cy+hgt//2+3
    patch=src[y0-6:y0,x0:x1].astype(float)        # pele da pálpebra acima
    lid=cv2.resize(patch,(x1-x0,y1-y0),interpolation=cv2.INTER_LINEAR)
    out=np.dstack([lid,np.zeros((y1-y0,x1-x0))])
    ph,pw=y1-y0,x1-x0
    yy,xx=np.mgrid[0:ph,0:pw]
    ell=((xx-pw/2)/(pw/2))**2+((yy-ph/2)/(ph/2))**2
    out[...,3]=np.clip((1.15-ell)*4,0,1)*255
    # linha dos cílios
    curve=ph*0.62+((xx-pw/2)/(pw/2))**2*-1.5
    lash=np.exp(-((yy-curve)**2)/1.2)*np.clip(1-ell,0,1)
    out[...,:3]=out[...,:3]*(1-0.55*lash[...,None])+np.array([45,28,20])*0.55*lash[...,None]
    return Image.fromarray(out.clip(0,255).astype(np.uint8)),(x0,y0)
for n,(cx,cy) in {'l':(838,231),'r':(874,231)}.items():
    im,pos=closed(cx,cy,18,7); im.save(O+f'eye-{n}.png'); print('eye',n,pos,im.size)
# ---------- dedos ----------
fx0,fy0,fx1,fy1=880,430,934,478
f=np.dstack([src[fy0:fy1,fx0:fx1],np.zeros((fy1-fy0,fx1-fx0))])
yy,xx=np.mgrid[0:fy1-fy0,0:fx1-fx0]
ell=((xx-(fx1-fx0)*0.48)/((fx1-fx0)*0.5))**2+((yy-(fy1-fy0)*0.55)/((fy1-fy0)*0.5))**2
f[...,3]=np.clip((1-ell)*3,0,1)*255
Image.fromarray(f.astype(np.uint8)).save(O+'fingers.png')
# ---------- painel: avatar, posts e destaques ----------
im=Image.open('source.jpg')
def circ(cx,cy,r,name,size=160):
    c=im.crop((cx-r,cy-r,cx+r,cy+r)).resize((size,size),Image.LANCZOS)
    mk=Image.new('L',(size*4,size*4),0);ImageDraw.Draw(mk).ellipse((0,0,size*4-1,size*4-1),fill=255)
    c.putalpha(mk.resize((size,size),Image.LANCZOS));c.save(O+name)
circ(327,128,47,'avatar.png',200)
for n,(cx,cy) in {'projetos':(308,453),'servicos':(390,453),'resultados':(470,453),'dicas':(545,450),'clientes':(618,450)}.items():
    circ(cx,cy,24,f'hl-{n}.png',120)
for i,box in enumerate([(266,541,392,641),(398,539,526,641),(532,539,666,636)]):
    im.crop(box).resize(((box[2]-box[0])*2,(box[3]-box[1])*2),Image.LANCZOS).save(O+f'post-{i+1}.jpg',quality=92)
print('ok')

# ---- pálpebras ----
import cv2,numpy as np
from PIL import Image
src=np.array(Image.open('source.jpg').convert('RGB')).astype(float)
def closed(cx,cy):
    x0,x1,y0,y1=cx-11,cx+11,cy-4,cy+5
    strip=src[cy+5:cy+8,x0:x1]*0.8+src[cy-6:cy-3,x0:x1]*0.2
    lid=cv2.resize(strip,(x1-x0,y1-y0),interpolation=cv2.INTER_LINEAR)
    ph,pw=y1-y0,x1-x0;yy,xx=np.mgrid[0:ph,0:pw]
    ell=((xx-pw/2+.5)/(pw/2))**2+((yy-ph/2+.5)/(ph/2))**2
    al=np.clip((1-ell)*2.2,0,1)
    curve=ph*0.6-((xx-pw/2)/(pw/2))**2*1.2
    lash=np.exp(-((yy-curve)**2)/0.7)*np.clip(1-((xx-pw/2)/(pw/2*0.95))**2,0,1)
    lid=lid*(1-0.6*lash[...,None])+np.array([55,32,22])*0.6*lash[...,None]
    out=np.dstack([lid,al*255]).clip(0,255).astype(np.uint8)
    return Image.fromarray(out),(x0,y0)
for n,c in {'l':(838,231),'r':(874,231)}.items():
    im,p=closed(*c);im.save(f'out/eye-{n}.png');print(n,p)

# suaviza as bordas das máscaras de vento
for n, edges in [('wind-plant', ('top', 'right')), ('wind-hang', ('top', 'right', 'left', 'bottom'))]:
    a = np.array(Image.open(f'out/{n}.png')).astype(float); h, w = a.shape; F = 14
    ry = np.ones(h); rx = np.ones(w)
    if 'top' in edges: ry[:F] *= np.linspace(0, 1, F)
    if 'bottom' in edges: ry[-F:] *= np.linspace(1, 0, F)
    if 'left' in edges: rx[:F] *= np.linspace(0, 1, F)
    if 'right' in edges: rx[-F:] *= np.linspace(1, 0, F)
    Image.fromarray((a * ry[:, None] * rx[None, :]).astype(np.uint8)).save(f'out/{n}.png')

# ---- v2: folhas com matte (pymatting) e base com os buracos preenchidos ----
# requer também: pip install pymatting
from pymatting import estimate_alpha_cf, estimate_foreground_ml
srcf = np.array(Image.open('source.jpg').convert('RGB')).astype(float) / 255
x0, y0, x1, y1 = 0, 150, 225, 478
img = srcf[y0:y1, x0:x1]; r, g, b = [img[..., i] for i in range(3)]
hsvp = cv2.cvtColor((img * 255).astype(np.uint8), cv2.COLOR_RGB2HSV).astype(float)
rb = np.array(Image.open('rb_plant.png'))[..., 3].astype(float) / 255
fg = ((g > r + .03) & (g > b + .02) & (hsvp[..., 1] > 60) & (rb > .15)) | ((r + g + b < .55) & (rb > .35)) | (rb > .75)
bg = (((r + g + b > 1.35) & (hsvp[..., 1] < 90)) | ((b > g + .02) & (b > r)) | (rb < .06)) & ~((g > r + .05) & (g > b + .05) & (rb > .3))
fg = cv2.erode(fg.astype(np.uint8), np.ones((2, 2), np.uint8)).astype(bool)
bg = cv2.erode(bg.astype(np.uint8), np.ones((3, 3), np.uint8)).astype(bool)
tri = np.full(fg.shape, .5); tri[bg] = 0; tri[fg] = 1; tri[fg & bg] = .5
a = np.clip(estimate_alpha_cf(img, tri), 0, 1); a[270:, 150:] = 0
F = estimate_foreground_ml(img, a)
Image.fromarray((np.dstack([F, a]).clip(0, 1) * 255).astype(np.uint8)).save(O + 'plant.png')

srcb = cv2.imread('source.jpg'); hole = np.zeros(srcb.shape[:2], np.uint8)
dog = np.array(Image.open('rb_dog.png')); dog[..., :3] = cv2.cvtColor(srcb[420:560, 1040:1215], cv2.COLOR_BGR2RGB)
Image.fromarray(dog).save(O + 'dog.png')
m = (dog[..., 3] > 30).astype(np.uint8) * 255; m[115:, :] = 0; hole[420:560, 1040:1215] |= m
pm = ((a * 255) > 12).astype(np.uint8) * 255; pm[-12:, :] = 0; hole[150:478, 0:225] |= pm
hole = cv2.dilate(hole, np.ones((7, 7), np.uint8))
base = cv2.inpaint(srcb, hole, 6, cv2.INPAINT_TELEA)
k = cv2.GaussianBlur(hole.astype(float) / 255, (0, 0), 3)[..., None]
base = (base * (1 - k) + cv2.GaussianBlur(base, (0, 0), 5) * k).astype(np.uint8)
cv2.imwrite(O + 'scene.jpg', base, [cv2.IMWRITE_JPEG_QUALITY, 93])
# recortes do rosto (piscar) e da mão (digitar): idênticos ao fundo
cv2.imwrite(O + 'face.png', base[212:248, 815:895])
cv2.imwrite(O + 'hand.png', base[428:480, 870:940])

# ---- v3: brilho do neon (a partir dos tubos da imagem) e primeiro plano (mesa/placa na frente do painel) ----
def _glow(m, col, k):
    g = cv2.GaussianBlur(m, (0, 0), 9) * 1.4 + cv2.GaussianBlur(m, (0, 0), 3) * 0.7 + cv2.GaussianBlur(m, (0, 0), 22) * 0.9
    out = np.zeros(m.shape + (4,), np.uint8); out[..., :3] = col; out[..., 3] = (np.clip(g * k, 0, 1) * 255).astype(np.uint8)
    return out
def _biggest(m):
    n, lab, st, _ = cv2.connectedComponentsWithStats((m > .3).astype(np.uint8))
    k = 1 + np.argmax(st[1:, 4]); return m * cv2.dilate((lab == k).astype(np.uint8), np.ones((5, 5), np.uint8))
c = base[0:300, 880:1170].astype(np.float32); bb, gg, rr = c[..., 0], c[..., 1], c[..., 2]
orange = _biggest(np.clip((rr - 180) / 50, 0, 1) * np.clip((rr - bb - 90) / 40, 0, 1) * np.clip((gg - 90) / 40, 0, 1))
blue = np.clip((bb - 150) / 50, 0, 1) * np.clip((bb - rr - 60) / 40, 0, 1)
Image.fromarray(_glow(orange, (255, 140, 45), 1.0)).save(O + 'neon-glow.png')
Image.fromarray(_glow(blue, (70, 140, 255), 1.2)).save(O + 'logo-glow.png')
fgc = cv2.cvtColor(base[596:756, 0:770], cv2.COLOR_BGR2RGB)
yy, xx = np.mgrid[596:756, 0:770]
fa = np.clip((yy - 652) / 3, 0, 1); fa[(xx >= 95) & (xx <= 236) & (yy >= 598)] = 1
Image.fromarray(np.dstack([fgc, (fa * 255).astype(np.uint8)])).save(O + 'foreground.png')

import shutil
for f in ['scene.jpg','dog.png','plant.png','face.png','hand.png','avatar.png','neon-glow.png','logo-glow.png','foreground.png']:
    shutil.copy('out/'+f, '../../public/images/scene/'+f)
for f in os.listdir('out'):
    if f.startswith(('hl-','post-')): shutil.copy('out/'+f, '../../public/images/seed/'+f)
print('Camadas geradas.')
