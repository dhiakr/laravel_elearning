<?php

use Illuminate\Foundation\Console\AboutCommand;

AboutCommand::add('LearnBridge', fn () => ['Shared database' => env('DB_DATABASE', 'learnbridge')]);
