<?php 

namespace Core\Notification\Traits;

use App\Models\UserGroup;
use App\Services\Interfaces\EmailManagerServiceInterface;
use App\Services\Interfaces\NotificationServiceInterface;
use Core\Email\EmailTemplate;

trait NotificationServiceTrait
{
    public function pushNotification($user, $template, $ref, $params)
    {
        $notificationService = app()->make(NotificationServiceInterface::class);
        
        if ($user instanceof UserGroup) {
            $to = $user;
        } else {
            $to = $user->id;
        }

        $notificationService->push($to, [
            'ref' => $ref,
            'template' => $template,
            'data' => $params
        ]);            
    }

    public function closeNotification($transaction)
    {
        $notificationService = app()->make(NotificationServiceInterface::class);
        $notificationService->close($transaction);
    }
}

?>