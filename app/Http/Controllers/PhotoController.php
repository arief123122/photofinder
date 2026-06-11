<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use thiagoalessio\TesseractOCR\TesseractOCR;

class PhotoController extends Controller
{
    public function upload(Request $request, Event $event)
    {
        $request->validate([
            'photos' => 'required|array',
            'photos.*' => 'image|mimes:jpg,jpeg,png,jfif,webp|max:10240',
        ]);

        foreach ($request->file('photos') as $file) {

            $path = $file->store(
                'events/' . $event->id . '/photos',
                'public'
            );

            $fullPath = storage_path('app/public/' . $path);

            $bibNumber = null;

            try {

                $text = (new TesseractOCR($fullPath))
                    ->executable('C:\Program Files\Tesseract-OCR\tesseract.exe')
                    ->config('tessedit_char_whitelist', '0123456789')
                    ->psm(11)
                    ->run();

                // Ambil semua angka 2 sampai 5 digit
                preg_match_all('/\d{2,5}/', $text, $matches);

                $numbers = $matches[0] ?? [];

                // Hapus angka duplikat
                $numbers = array_unique($numbers);

                // Simpan banyak nomor menjadi: 103,241,1043
                $bibNumber = count($numbers) > 0
                    ? implode(',', $numbers)
                    : null;

            } catch (\Throwable $e) {

                $bibNumber = null;

            }

            Photo::create([
                'event_id' => $event->id,
                'photo_path' => $path,
                'bib_number' => $bibNumber,
            ]);
        }

        return back()->with(
            'success',
            'Foto berhasil diupload dan nomor bib selesai discan'
        );
    }

    public function update(Request $request, Photo $photo)
    {
        $request->validate([
            'bib_number' => 'nullable|string|max:255',
        ]);

        $photo->update([
            'bib_number' => $request->bib_number,
        ]);

        return back()->with(
            'success',
            'Nomor bib berhasil diperbarui'
        );
    }

    public function destroy(Photo $photo)
    {
        if (
            $photo->photo_path &&
            Storage::disk('public')->exists($photo->photo_path)
        ) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return back()->with(
            'success',
            'Foto berhasil dihapus'
        );
    }
}