<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageReply;
use App\Models\ContactMessage;
use App\Support\AdminContext;
use App\Support\TableQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    public const STATUS_FILTERS = [
        'unread' => 'Belum dibaca',
        'read' => 'Sudah dibaca',
        'unreplied' => 'Belum dibalas',
        'replied' => 'Sudah dibalas',
    ];

    public const SORT_OPTIONS = [
        'newest' => 'Terbaru dulu',
        'oldest' => 'Terlama dulu',
        'name_asc' => 'Nama pengirim (A–Z)',
        'name_desc' => 'Nama pengirim (Z–A)',
    ];

    public function index(Request $request)
    {
        $query = ContactMessage::with('school')
            ->where('school_id', AdminContext::schoolId());

        $totalAll = (clone $query)->count();

        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $date = $request->query('date');
        $order = trim((string) $request->query('order', 'newest'));

        if ($q !== '') {
            TableQuery::whereAnyLike($query, ['name', 'email', 'phone', 'message'], $q);
        }

        if ($status === 'unread') {
            $query->where('is_read', false);
        } elseif ($status === 'read') {
            $query->where('is_read', true);
        } elseif ($status === 'replied') {
            $query->whereNotNull('replied_at');
        } elseif ($status === 'unreplied') {
            $query->whereNull('replied_at');
        } else {
            $status = '';
        }

        $cleanDate = TableQuery::isDateInput($date) ? trim((string) $date) : '';
        if ($cleanDate !== '') {
            $query->whereDate('created_at', $cleanDate);
        }

        if (! array_key_exists($order, self::SORT_OPTIONS)) {
            $order = 'newest';
        }

        match ($order) {
            'oldest' => $query->orderBy('created_at', 'asc')->orderBy('id', 'asc'),
            'name_asc' => $query->orderByRaw('LOWER(name) asc')->orderBy('id', 'desc'),
            'name_desc' => $query->orderByRaw('LOWER(name) desc')->orderBy('id', 'desc'),
            default => $query->orderBy('created_at', 'desc')->orderBy('id', 'desc'),
        };

        $messages = $query->paginate(20)->withQueryString();
        $hasActiveFilters = $q !== '' || $status !== '' || $cleanDate !== '' || $order !== 'newest';

        return view('admin.messages', [
            'messages' => $messages,
            'totalAll' => $totalAll,
            'statusFilters' => self::STATUS_FILTERS,
            'sortOptions' => self::SORT_OPTIONS,
            'filters' => [
                'q' => $q,
                'status' => $status,
                'date' => $cleanDate,
                'order' => $order,
            ],
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }

    public function read(int $id)
    {
        $this->find($id)->update(['is_read' => true]);

        return back();
    }

    public function reply(Request $request, int $id)
    {
        $message = $this->find($id);

        $data = $request->validate([
            'reply' => 'required|string|max:5000',
        ]);

        if (blank($message->email)) {
            return back()->withErrors(['reply' => 'Pengirim tidak memiliki email, balasan tidak dapat dikirim.']);
        }

        $message->fill([
            'reply' => $data['reply'],
            'replied_at' => now(),
            'replied_by' => $request->user()->id,
            'is_read' => true,
        ]);

        try {
            Mail::to($message->email)->send(new ContactMessageReply($message, $message->school));
        } catch (\Throwable $e) {
            report($e);

            // Jawaban belum disimpan agar bisa dicoba lagi
            return back()->withErrors(['reply' => 'Email gagal terkirim. Periksa pengaturan email lalu coba lagi.'])->withInput();
        }

        $message->save();

        return back()->with('status', 'Balasan terkirim ke '.$message->email.'.');
    }

    public function destroy(int $id)
    {
        $this->find($id)->delete();

        return back()->with('status', 'Pesan dihapus.');
    }

    private function find(int $id): ContactMessage
    {
        return ContactMessage::where('school_id', AdminContext::schoolId())->findOrFail($id);
    }
}