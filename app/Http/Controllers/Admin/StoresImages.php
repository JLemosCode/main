<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait StoresImages
{
    protected function storeImage(Request $request, string $field, string $dir, ?string $old = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $old;
        }

        if ($old && ! str_starts_with($old, 'images/')) {
            Storage::disk('public')->delete($old);
        }

        return $request->file($field)->store($dir, 'public');
    }

    /** @return list<string> */
    protected function tags(?string $value): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $value))));
    }
}
