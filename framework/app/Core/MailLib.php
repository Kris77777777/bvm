<?php

namespace App\Core;

use Log;
use Exception;
use Illuminate\Support\Facades\Mail;

class MailLib 
{
	public static function LogMail($title, $data, $user, $sender, $status)
    {
		EmailLog::create([
			'from' 	=> $sender,
			'to'	=> $user,
			'data'	=> json_encode($data),
			'title'	=> $title,
			'status'=> $status
		]);
	}


	public static function sendMailUsers($template, $title, $data, $users, $sender = null)
    {
        $sender = $sender ?? config('mail.sender');

		$data['sender'] = $sender;
		// Send Mail to user
		
		foreach($users as $user){
			$reciever = [
				'email' => $user['email'],
				'name'  => $user['name']
			];
			$data['name'] = $user['name'];
			$data['email'] = $user['email'];
			try {
                Mail::send($template, $data, function($message) use ($reciever, $title)
                {
                    $message->to($reciever['email'], $reciever['name'])->subject($title);
				});

                self::LogMail($title, null, $user['email'], $sender, (empty($result)) ? 'sent' : 'fail');
            } catch (Exception $ex){
                Log::info('send mail: ',['error'  => $ex->getMessage()]);
                self::LogMail($title, $ex->getMessage(), $user['email'], $sender, 'fail');
            }
		}

		return true;
	}
}
