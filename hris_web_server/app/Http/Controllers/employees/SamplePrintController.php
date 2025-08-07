<?php

namespace App\Http\Controllers\employees;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Support\Facades\Storage;

class SamplePrintController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        //
        $templatePath = storage_path('app/templates/sample.docx');
        $templateProcessor = new TemplateProcessor($templatePath);

        $templateProcessor->setValue('name', 'sample name');
        $templateProcessor->setValue('email', 'sample@mail.com');

        $outputPath = storage_path("app/generated_docs/sample_generated.docx");
        $templateProcessor->saveAs($outputPath);

        return response()->download($outputPath);
    }
}
