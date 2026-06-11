<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class FaceSearchController extends Controller
{
    public function search(Request $request, Event $event)
    {
        set_time_limit(300);

        $request->validate([
            'selfie' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $selfiePath = $request->file('selfie')->store(
            'selfies',
            'public'
        );

        $fullSelfiePath = storage_path('app/public/' . $selfiePath);

        $eventPhotoFolder = storage_path(
            'app/public/events/' . $event->id . '/photos'
        );

        $scriptPath = base_path('python/face_search.py');

        $python = 'py';

        $command =
            $python . ' ' .
            escapeshellarg($scriptPath) . ' ' .
            escapeshellarg($fullSelfiePath) . ' ' .
            escapeshellarg($eventPhotoFolder) . ' ' .
            escapeshellarg($event->id) .
            ' 2>&1';

        $output = shell_exec($command);

        /*
        |--------------------------------------------------------------------------
        | Ambil JSON dari output Python
        |--------------------------------------------------------------------------
        | Kadang DeepFace/TensorFlow mengeluarkan warning,
        | sehingga output bukan JSON murni.
        */
        $matchedFiles = json_decode($output, true);

        if (!is_array($matchedFiles)) {

            preg_match('/\[(.*?)\]/s', $output, $matches);

            if (isset($matches[0])) {
                $matchedFiles = json_decode($matches[0], true);
            }
        }

        if (!is_array($matchedFiles)) {
            $matchedFiles = [];
        }

        /*
        |--------------------------------------------------------------------------
        | Cari foto berdasarkan path penuh
        |--------------------------------------------------------------------------
        */
        $photos = $event->photos()
            ->whereIn('photo_path', $matchedFiles)
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Fallback cari berdasarkan nama file
        |--------------------------------------------------------------------------
        */
        if ($photos->count() == 0 && count($matchedFiles) > 0) {

            $fileNames = [];

            foreach ($matchedFiles as $file) {
                $fileNames[] = basename($file);
            }

            $photos = $event->photos()
                ->where(function ($query) use ($fileNames) {

                    foreach ($fileNames as $fileName) {
                        $query->orWhere(
                            'photo_path',
                            'LIKE',
                            '%' . $fileName
                        );
                    }

                })
                ->latest()
                ->get();
        }

        return view('event-show', [
            'event' => $event,
            'photos' => $photos,
            'faceSearch' => true,
            'matchedFiles' => $matchedFiles,
            'faceDebug' => $output,
        ]);
    }
}