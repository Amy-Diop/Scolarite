<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {}

    public function index()
    {
        $notifications = Auth::user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return response()->json($notifications);
    }

    public function marquerCommeLue($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);
            
        $notification->marquerCommeLue();
        
        return response()->json(['message' => 'Notification marquée comme lue']);
    }

    public function marquerToutesCommeLues()
    {
        Notification::where('user_id', Auth::id())
            ->where('lu', false)
            ->update([
                'lu' => true,
                'date_lecture' => now()
            ]);
            
        return response()->json(['message' => 'Toutes les notifications marquées comme lues']);
    }

    public function nonLues()
    {
        $count = Notification::where('user_id', Auth::id())
            ->nonLues()
            ->count();
            
        return response()->json(['count' => $count]);
    }
}
