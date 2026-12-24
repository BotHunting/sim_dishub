<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

abstract class TestCase extends BaseTestCase
{
    /**
     * Muat skema SQLite dishub_sim (mirror database/dishub_sim.sql) pada
     * koneksi sqlite (mis. :memory: saat test suite) agar query Eloquent
     * tersedia tanpa menyentuh database MySQL existing.
     */
    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::unprepared(file_get_contents(base_path('tests/Fixtures/dishub_sim_sqlite.sql')));
        }
    }
}
