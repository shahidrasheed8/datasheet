<?php

namespace App\Http\Controllers;

use App\Models\Datasheet;
use App\Models\DensityFluid;
use App\Models\Post;
use App\Models\ProductModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use setasign\Fpdi\Tcpdf\Fpdi;
use App\Services\CustomPDF;

class BaseController extends Controller
{
    //download all pdfs
    public function allpdf()
    {
        $userId = Auth::user()->id;
        $datasheets = Datasheet::where('user_id', $userId)->get();
        $pdfFiles = [];

        // Generate individual PDFs for each datasheet
        foreach ($datasheets as $data) {
            $pdf = PDF::loadView('pdf', ['data' => $data]);
            $output = $pdf->output();
            $fileName = storage_path('app/temp/pdf_' . $data->id . '.pdf');
            file_put_contents($fileName, $output);
            $pdfFiles[] = $fileName;
        }

        // Combine PDFs
        $fpdi = new Fpdi();
        foreach ($pdfFiles as $file) {
            $pageCount = $fpdi->setSourceFile($file);
            for ($i = 1; $i <= $pageCount; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);

                $fpdi->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $fpdi->useTemplate($template);
            }
        }

        // Output the combined PDF
        $combinedFileName = 'combined.pdf';
        $combinedPdf = $fpdi->Output('S');

        // Clean up temporary files
        foreach ($pdfFiles as $file) {
            unlink($file);
        }

        return response()->streamDownload(function () use ($combinedPdf) {
            echo $combinedPdf;
        }, $combinedFileName);
    }
    public function deleteDatasheet(Request $request)
    {
        $id = Auth::user()->id; // Assuming ids are sent as an array in the request

        // Validate the request data if necessary

        // Delete the records
        Datasheet::where('user_id', $id)->delete;


        // Optionally, you can return a response
        return redirect()->back();
    }
    // public function pdf()
    // {
    //     $pdf = PDF::loadView('pdf');

    //     // Generate a temporary file path
    //     $tempFilePath = tempnam(sys_get_temp_dir(), 'customer_') . '.pdf';

    //     // Save the PDF to the temporary file
    //     File::put($tempFilePath, $pdf->output());

    //     // Download the temporary file
    //     return response()->download($tempFilePath, 'customer.pdf')->deleteFileAfterSend(true);
    // }
    public function pdf(Request $request)
    {
        // //   return view('pdf');
        // //dd($request->all());
        $id = $request->id;
        $data = Datasheet::find($id);
        // // dd($data->product_model->modal_name);
        $pdf = PDF::loadView('pdf', ['data' => $data]);
        return $pdf->stream('pdf.pdf');
        return view('pdf' ,compact('data'));

    }
    public function add_post()
    {
        return view('layouts.main');
    }
    //datasheet
    public function datasheet()
    {
        return view('datasheet');
    }
    public function storeDatasheet(Request $request)
    {
        //dd($request->all());
        // Validate the request data
        $validated = $request->validate([
            'client_name' => 'required',
            'project_name' => 'required',
            'date' => 'required|date',
            'fluid_value' => 'required',
            'flow_rate' => 'required|numeric',
            'temperature' => 'required',
            'position' => 'required',
            'quantity' => 'required|integer',
            'model_id' => 'required|integer',
        ]);
        $user_id = Auth::user()->id;
        //dd(  $user_id);
        $data = array(
            'client_name' => $request->client_name,
            'project_name' => $request->project_name,
            'date' => $request->date,
            'fluid_value' => $request->fluid_value,
            'flow_rate' => $request->flow_rate,
            'temperature' => $request->temperature,
            'position' => $request->position,
            'quantity' => $request->quantity,
            'model_id' => $request->model_id,
            'user_id' => $user_id,
        );

        if ($validated) {
            Datasheet::create($data);
            return redirect()->back();
        } else {
            return back()->withErrors($validated);
        }
    }
    public function insertRecord()

    {

        $records = [
            [
                'modal_name' => 'SD 50x50',
                'product_code' => '4570-010',
                'body_material' => 'Cast Iron',
                'cover_material' => 'Cast Iron',
                'cover_bolt_material' => 'Stainless Steel 304',
                'cartridge_material' => 'Stainless Steel 304',
                'supporting_bolt_size' => 'M10 x 1.5P x 40L',
                'o_ring_material' => 'Rubber NBR',
                'suction_flange' => 'DN50',
                'discharge_flange' => 'DN50',
                'flange_rating' => 'DIN, PN16',
                'no_pressure_ports' => '2x Pre/post strainer',
                'drain_plug' => 'Female 3/8" (PT)',
                'pressure_ports' => 'Female 1/4" (PT)',
                'A' => '232',
                'B' => '165',
                'C' => '100',
                'D' => '161',
                'E' => '1100',
                'weight' => '10',
                'perforation_d' => '3',
                'pitch_p' => '4.2',
                'porous_ratio' => '46.4',
                'surface' => '211.008',
                'cv_single_layer' => '120',
                'cv_secondary_layer' => '103',
                'pressure' => '10'
            ],
            [
                'modal_name' => 'SD 65x50',
                'product_code' => '4570-011',
                'body_material' => 'Cast Iron',
                'cover_material' => 'Cast Iron',
                'cover_bolt_material' => 'Stainless Steel 304',
                'cartridge_material' => 'Stainless Steel 304',
                'supporting_bolt_size' => 'M10 x 1.5P x 40L',
                'o_ring_material' => 'Rubber NBR',
                'suction_flange' => 'DN65',
                'discharge_flange' => 'DN50',
                'flange_rating' => 'DIN, PN16',
                'no_pressure_ports' => '2x Pre/post strainer',
                'drain_plug' => 'Female 3/8" (PT)',
                'pressure_ports' => 'Female 1/4" (PT)',
                'A' => '235.5',
                'B' => '153',
                'C' => '118',
                'D' => '197.5',
                'E' => '1100',
                'weight' => '15',
                'perforation_d' => '3',
                'pitch_p' => '4.2',
                'porous_ratio' => '46.4',
                'surface' => '322.635',
                'cv_single_layer' => '120',
                'cv_secondary_layer' => '103',
                'pressure' => '10'
            ],
            [
                'modal_name' => 'SD 80x50',
                'product_code' => '4570-012',
                'body_material' => 'Cast Iron',
                'cover_material' => 'Cast Iron',
                'cover_bolt_material' => 'Stainless Steel 304',
                'cartridge_material' => 'Stainless Steel 304',
                'supporting_bolt_size' => 'M10 x 1.5P x 40L',
                'o_ring_material' => 'Rubber NBR',
                'suction_flange' => 'DN80',
                'discharge_flange' => 'DN50',
                'flange_rating' => 'DIN, PN16',
                'no_pressure_ports' => '2x Pre/post strainer',
                'drain_plug' => 'Female 3/8" (PT)',
                'pressure_ports' => 'Female 1/4" (PT)',
                'A' => '255',
                'B' => '165',
                'C' => '120',
                'D' => '205',
                'E' => '1100',
                'weight' => '15',
                'perforation_d' => '3',
                'pitch_p' => '4.2',
                'porous_ratio' => '46.4',
                'surface' => '322.635',
                'cv_single_layer' => '120',
                'cv_secondary_layer' => '103',
                'pressure' => '10'
            ],
            [
                'modal_name' => 'SD 100x50',
                'product_code' => '4570-013',
                'body_material' => 'Cast Iron',
                'cover_material' => 'Cast Iron',
                'cover_bolt_material' => 'Stainless Steel 304',
                'cartridge_material' => 'Stainless Steel 304',
                'supporting_bolt_size' => 'M10 x 1.5P x 40L',
                'o_ring_material' => 'Rubber NBR',
                'suction_flange' => 'DN100',
                'discharge_flange' => 'DN50',
                'flange_rating' => 'DIN, PN16',
                'no_pressure_ports' => '2x Pre/post strainer',
                'drain_plug' => 'Female 3/8" (PT)',
                'pressure_ports' => 'Female 1/4" (PT)',
                'A' => '271',
                'B' => '168',
                'C' => '130',
                'D' => '245',
                'E' => '1600',
                'weight' => '20',
                'perforation_d' => '3',
                'pitch_p' => '4.2',
                'porous_ratio' => '46.4',
                'surface' => '556.722',
                'cv_single_layer' => '120',
                'cv_secondary_layer' => '103',
                'pressure' => '10'
            ],
            [
                'modal_name' => 'SD  65x65',
                'product_code' => '4570-014',
                'body_material' => 'Cast Iron',
                'cover_material' => 'Cast Iron',
                'cover_bolt_material' => 'Stainless Steel 304',
                'cartridge_material' => 'Stainless Steel 304',
                'supporting_bolt_size' => 'M10 x 1.5P x 40L',
                'o_ring_material' => 'Rubber NBR',
                'suction_flange' => 'DN65',
                'discharge_flange' => 'DN50',
                'flange_rating' => 'DIN, PN16',
                'no_pressure_ports' => '2x Pre/post strainer',
                'drain_plug' => 'Female 3/8" (PT)',
                'pressure_ports' => 'Female 1/4" (PT)',
                'A' => '235.5',
                'B' => '153',
                'C' => '118',
                'D' => '197.5',
                'E' => '1100',
                'weight' => '15',
                'perforation_d' => '3',
                'pitch_p' => '4.2',
                'porous_ratio' => '46.4',
                'surface' => '322.635',
                'cv_single_layer' => '160',
                'cv_secondary_layer' => '135',
                'pressure' => '10'
            ],
        ];

        // Assuming 'ContactCustomRelationships' is the model associated with your table
        // foreach ($records as $record) {
        //     ProductModel::create($record);
        // }
        return ('success');
    }
    public function cadDownload($id)
    {
        $data = Datasheet::find($id);
        if (!$data) {
            abort(404);
        }

        // Create a temporary CAD file path
        $tempFile = storage_path('app/temp/cad_' . $data->id . '.dwg');

        // For now, we'll create a placeholder DWG file with datasheet information
        // In a real implementation, this would be an actual CAD drawing
        $dwgContent = $this->generatePlaceholderDWG($data);

        file_put_contents($tempFile, $dwgContent);

        return response()->download($tempFile, "datasheet_{$data->id}.dwg")
            ->deleteFileAfterSend(true);
    }

    private function generatePlaceholderDWG($data)
    {
        // Generate a simple placeholder DWG binary content
        // This contains the datasheet information as text embedded in the file
        $content = '; AutoCAD Drawing File' . "\n" .
            '; Generated for: ' . $data->client_name . "\n" .
            '; Project: ' . $data->project_name . "\n" .
            '; Date: ' . $data->date . "\n" .
            '; Model: ' . ($data->product_model?->modal_name ?? 'N/A') . "\n" .
            '; Position: ' . ($data->position ?? 'N/A') . "\n" .
            '; Quantity: ' . ($data->quantity ?? 'N/A') . "\n" .
            '; Fluid: ' . ($data->fluid_value ?? 'N/A') . "\n" .
            '; Flow Rate: ' . ($data->flow_rate ?? 'N/A') . " m³/h" . "\n" .
            '; Temperature: ' . ($data->temperature ?? 'N/A') . "\n" .
            "\n" .
            '; Datasheet Technical Specifications' . "\n" .
            '; This is a placeholder DWG file generated by the DB Builder system.' . "\n" .
            '; Actual CAD drawings should be stored in the library.' . "\n";

        return $content;
    }
}