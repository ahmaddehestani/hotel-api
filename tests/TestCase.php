<?php

namespace Tests;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;
use Tests\Concerns\ConfiguresIsolatedTestDatabase;

abstract class TestCase extends BaseTestCase
{
    use ConfiguresIsolatedTestDatabase;
    use CreatesApplication;

    protected string $testingStorageRoot;

    protected function setUp(): void
    {
        parent::setUp();

        $this->configureIsolatedTestDatabaseConnection();
        Cache::setDefaultDriver('array');
        Cache::flush();

        $this->testingStorageRoot = sys_get_temp_dir().DIRECTORY_SEPARATOR.'hotel-api-tests-'.Str::uuid();
        foreach (['local', 'public'] as $disk) {
            $root = $this->testingStorageRoot.DIRECTORY_SEPARATOR.$disk;
            File::ensureDirectoryExists($root);
            config(['filesystems.disks.'.$disk.'.root' => $root]);
            Storage::forgetDisk($disk);
        }

        Http::preventStrayRequests();
        Mail::fake();
        Notification::fake();
        Queue::fake();
    }

    protected function tearDown(): void
    {
        if (isset($this->testingStorageRoot)) {
            File::deleteDirectory($this->testingStorageRoot);
        }

        parent::tearDown();
    }
}
