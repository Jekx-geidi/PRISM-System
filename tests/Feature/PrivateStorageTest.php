<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Backend.md / SECURITY.md: private storage, downloads only through policy-checked controllers.
 */
class PrivateStorageTest extends TestCase
{
    public function test_default_disk_is_outside_the_public_web_root(): void
    {
        $root = config('filesystems.disks.'.config('filesystems.default').'.root');

        $this->assertSame(storage_path('app/private'), $root);
    }

    public function test_framework_does_not_serve_private_files_directly(): void
    {
        $this->assertFalse(Route::has('storage.local'), 'Private disk must not register a file-serving route');
    }
}
