<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DesignFile;
use Illuminate\Http\Request;

class DesignFileController extends Controller
{
    /**
     * Review file desain: approve / revision / rejected.
     */
    public function review(Request $request, DesignFile $file)
    {
        $request->validate([
            'status'          => 'required|in:approved,revision,rejected',
            'reviewer_notes'  => 'nullable|string|max:500',
        ]);

        $file->update([
            'status'         => $request->status,
            'reviewer_id'    => auth()->id(),
            'reviewer_notes' => $request->reviewer_notes,
            'reviewed_at'    => now(),
        ]);

        $label = match($request->status) {
            'approved' => 'disetujui',
            'revision' => 'perlu revisi',
            'rejected' => 'ditolak',
        };

        return back()->with('success', "File desain \"{$file->original_name}\" berhasil {$label}.");
    }
}