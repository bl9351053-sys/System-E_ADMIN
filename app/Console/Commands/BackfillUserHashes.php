<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class BackfillUserHashes extends Command
{
    protected $signature = 'users:backfill-hashes {--dry-run}';
    protected $description = 'Disabled: This command would backfill hashes; disabled because encryption is handled at model-level and the team asked not to add migrations.';

    public function handle(): int
    {
        $this->error('This command is disabled. No-op by choice.');
        return 1;
    }
}
