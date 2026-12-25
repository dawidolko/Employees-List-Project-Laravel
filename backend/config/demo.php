<?php

/*
 * The public demo (deploy/README.md) and the limits of the exports. The application has no form that stores anything,
 * so the demo only shows a notice, hides the contact row, keeps search engines out until DEMO_INDEX is on and allows
 * smaller PDF files, because a PDF is built whole in memory.
 */
return [
    'enabled' => (bool) env('DEMO_MODE', false),
    'index' => (bool) env('DEMO_INDEX', false),
    'pdf_rows' => (int) env('EXPORT_PDF_ROWS', 1000),
    'pdf_memory' => env('EXPORT_PDF_MEMORY', '4096M'),
    'exports_per_minute' => (int) env('EXPORTS_PER_MINUTE', 20),
];
