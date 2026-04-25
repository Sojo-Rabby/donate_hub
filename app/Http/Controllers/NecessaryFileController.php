<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNecessaryFileRequest;
use App\Models\NecessaryFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class NecessaryFileController extends Controller
{
    public function index(): View
    {
        return view('necessary-files.index', [
            'necessaryFiles' => NecessaryFile::query()
                ->orderBy('order_number')
                ->orderBy('id')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('necessary-files.create');
    }

    public function store(StoreNecessaryFileRequest $request): RedirectResponse
    {
        $payload = $this->buildPayload($request);

        NecessaryFile::query()->create($payload);

        return redirect()
            ->route('necessary-files.index')
            ->with('success', 'Necessary PDF/Image file added successfully.');
    }

    public function edit(NecessaryFile $necessaryFile): View
    {
        return view('necessary-files.edit', [
            'necessaryFile' => $necessaryFile,
        ]);
    }

    public function update(StoreNecessaryFileRequest $request, NecessaryFile $necessaryFile): RedirectResponse
    {
        $payload = $this->buildPayload($request, $necessaryFile);

        $necessaryFile->update($payload);

        return redirect()
            ->route('necessary-files.index')
            ->with('success', 'Necessary PDF/Image file updated successfully.');
    }

    public function show(NecessaryFile $necessaryFile): View
    {
        return view('necessary-files.show', [
            'necessaryFile' => $necessaryFile,
        ]);
    }

    public function stream(NecessaryFile $necessaryFile): BinaryFileResponse
    {
        return response()->file(
            public_path(ltrim($necessaryFile->file_path, '/')),
            [
                'Content-Type' => $necessaryFile->file_type === 'pdf' ? 'application/pdf' : File::mimeType(public_path(ltrim($necessaryFile->file_path, '/'))),
                'Content-Disposition' => 'inline; filename="'.$necessaryFile->original_name.'"',
            ]
        );
    }

    public function download(NecessaryFile $necessaryFile): BinaryFileResponse
    {
        return response()->download(
            public_path(ltrim($necessaryFile->file_path, '/')),
            $necessaryFile->original_name
        );
    }

    public function destroy(NecessaryFile $necessaryFile): RedirectResponse
    {
        $this->deletePhysicalFile($necessaryFile->file_path);
        $necessaryFile->delete();

        return redirect()
            ->route('necessary-files.index')
            ->with('success', 'Necessary PDF/Image file deleted successfully.');
    }

    private function buildPayload(StoreNecessaryFileRequest $request, ?NecessaryFile $necessaryFile = null): array
    {
        $payload = $request->safe()->except(['upload_file']);

        if ($request->hasFile('upload_file')) {
            if ($necessaryFile) {
                $this->deletePhysicalFile($necessaryFile->file_path);
            }

            $destinationDirectory = public_path('UploadFiles/NecessaryFiles');
            if (! File::exists($destinationDirectory)) {
                File::makeDirectory($destinationDirectory, 0755, true);
            }

            $file = $request->file('upload_file');
            $extension = strtolower((string) $file->getClientOriginalExtension());
            $filename = now()->format('YmdHis').'_'.$this->randomSuffix().'.'.$extension;
            $file->move($destinationDirectory, $filename);

            $payload['file_path'] = '/UploadFiles/NecessaryFiles/'.$filename;
            $payload['original_name'] = $file->getClientOriginalName();
            $payload['file_type'] = $extension === 'pdf' ? 'pdf' : 'image';
        } elseif ($necessaryFile) {
            $payload['file_path'] = $necessaryFile->file_path;
            $payload['original_name'] = $necessaryFile->original_name;
            $payload['file_type'] = $necessaryFile->file_type;
        }

        return $payload;
    }

    private function deletePhysicalFile(?string $filePath): void
    {
        if (! $filePath) {
            return;
        }

        $absolutePath = public_path(ltrim($filePath, '/'));

        if (File::exists($absolutePath)) {
            File::delete($absolutePath);
        }
    }

    private function randomSuffix(): string
    {
        return (string) str()->random(10);
    }
}
