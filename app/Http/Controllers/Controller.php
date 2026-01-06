<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use DB;
use Mail;
use Log;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
	public function sendmail($email_slug,$replaceData,$email,$name){
        // echo"<pre>";print_r($replaceData);die;
        $email_template = DB::table('email_templates')
		//->select('email_templates.*')
		->where('email_slug','=',$email_slug)->first();
       
		$vars = explode(',',$email_template->variables);
        $email_content = $email_template->body;
        foreach($vars as $var){
            $email_content = str_replace($var,@$replaceData[$var],$email_content);
        }
        $subject = $email_template->subject;
        
		//foreach($vars as $var){
		//	$subject = str_replace($var,@$replaceData[$var],$subject);
		//}
        
        $data = array('email_content'=>$email_content);
        try{
			//Log::info($data);
            Mail::send('mail', $data, function($message)   use ($email,$name,$subject) {
                $message->to($email, $name)->subject($subject);
                $message->from('hello@example.com','admin');
            });
        } catch(\Exception $e){
			
            Log::info($e->getMessage());
			return $e->getMessage();
        }
    }
}