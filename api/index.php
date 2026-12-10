<?php

// Vercel entry point (vercel-php runtime). The serverless filesystem is read-only apart from
// /tmp; vercel.json points Laravel's caches and compiled views there.
if (! is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0755, true);
}

require __DIR__.'/../public/index.php';
