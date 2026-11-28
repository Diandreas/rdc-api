<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PushNotification;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PushNotificationController extends Controller
{
    public function index()
    {
        $notifications = PushNotification::with('createdBy')
            ->latest()
            ->paginate(15);

        $stats = [
            'sent'      => PushNotification::where('status', 'sent')->count(),
            'scheduled' => PushNotification::where('status', 'scheduled')->count(),
            'failed'    => PushNotification::where('status', 'failed')->count(),
            'draft'     => PushNotification::where('status', 'draft')->count(),
        ];

        return view('admin.push-notifications.index', compact('notifications', 'stats'));
    }

    public function create()
    {
        $topics = PushNotification::$topics;
        return view('admin.push-notifications.create', compact('topics'));
    }

    public function store(Request $request, FcmService $fcm)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:200',
            'body'         => 'required|string|max:1000',
            'topic'        => 'required|in:' . implode(',', array_keys(PushNotification::$topics)),
            'send_option'  => 'required|in:now,scheduled',
            'scheduled_at' => 'required_if:send_option,scheduled|nullable|date|after:now',
        ]);

        $data = [];
        if (isset(PushNotification::$topicTypes[$validated['topic']])) {
            $data['type'] = PushNotification::$topicTypes[$validated['topic']];
        }

        $notification = PushNotification::create([
            'title'        => $validated['title'],
            'body'         => $validated['body'],
            'topic'        => $validated['topic'],
            'data'         => $data,
            'status'       => $validated['send_option'] === 'now' ? 'draft' : 'scheduled',
            'scheduled_at' => $validated['send_option'] === 'scheduled' ? $validated['scheduled_at'] : null,
            'created_by'   => Auth::id(),
        ]);

        if ($validated['send_option'] === 'now') {
            $this->dispatchNow($fcm, $notification);
        }

        $message = $validated['send_option'] === 'now'
            ? 'Notification envoyée avec succès.'
            : 'Notification programmée pour le ' . \Carbon\Carbon::parse($validated['scheduled_at'])->format('d/m/Y à H:i') . '.';

        return redirect()->route('admin.push-notifications.index')->with('success', $message);
    }

    public function sendNow(PushNotification $pushNotification, FcmService $fcm)
    {
        if ($pushNotification->status === 'sent') {
            return back()->with('error', 'Cette notification a déjà été envoyée.');
        }

        $this->dispatchNow($fcm, $pushNotification);

        return back()->with('success', 'Notification envoyée.');
    }

    public function destroy(PushNotification $pushNotification)
    {
        if ($pushNotification->status === 'sent') {
            return back()->with('error', 'Impossible de supprimer une notification déjà envoyée.');
        }

        $pushNotification->delete();
        return redirect()->route('admin.push-notifications.index')->with('success', 'Notification supprimée.');
    }

    private function dispatchNow(FcmService $fcm, PushNotification $notification): void
    {
        $data = $notification->data ?? [];

        $success = $fcm->sendToTopic($notification->topic, $notification->title, $notification->body, $data);

        $notification->update([
            'status'        => $success ? 'sent' : 'failed',
            'sent_at'       => $success ? now() : null,
            'error_message' => $success ? null : 'FCM send failed',
        ]);
    }
}
