<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\Log;
use App\Models\WhatsappLead;
use App\TemplateHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BotController extends Controller
{
    protected function sendResponse($data_to_send)
    {
        $log = new Log();
        $log->response = json_encode($data_to_send);
        $log->location = 'data @ sendResponse';
        $log->save();
        
        $responseData = $data_to_send;
        $whatsapp_no = $responseData['to'];
        
        
        $log = new Log();
        $log->response = $whatsapp_no;
        $log->location = 'whatsapp_no';
        $log->save();
        
        
       

        //  $chatSession = ChatSession::where(['phone' => '916387707276'])->update(['waiting' => 0]);
         
        $info_whatsapp_business = [
            "verify_token" => config('services.whatsapp_business.verify_token'),
            "access_token" => config('services.whatsapp_business.access_token'),
            "api_version" => config('services.whatsapp_business.api_version'),
            "phone_number_id_whatsapp_business" => config('services.whatsapp_business.phone_number_id_whatsapp_business'),
        ];
        $headers = ["Content-Type" => "application/json"];
        $token = config('services.whatsapp_business.access_token');
    
    
        $log = new Log();
        $log->response = $token;
        $log->location = 'new token';
        $log->save();
        
        
        $response = Http::withHeaders($headers)->post('https://graph.facebook.com/' . $info_whatsapp_business["api_version"] . "/" .$info_whatsapp_business["phone_number_id_whatsapp_business"] . '/messages?access_token=' . $token, $data_to_send);
    
        
        $action_type = null;

        foreach ($responseData['interactive']['action']['buttons'] as $button) {
            if ($button['reply']['id'] == 30) {
                $action_type = 'BUY';
                break;
            } elseif ($button['reply']['id'] == 44) {
                $action_type = 'SELL';
                break;
            }
        }

        
    }

    protected function getResponseTemplate($body): string
    {
        $body = strtolower($body);
        // register accepted interaction codes;
        switch ($body) {
            case 'computers':
                return TemplateHandler::computersResponse();
            case 'development':
                return TemplateHandler::devResponse();
            case 'networks':
                return TemplateHandler::networks();
            case 'repairs':
                return TemplateHandler::repairs();
            case 'accessories':
                return TemplateHandler::accessories();
            case 'web':
                return TemplateHandler::web();
            case 'desktop':
                return TemplateHandler::desktop();
            case 'mobile':
                return TemplateHandler::mobile();
            case 'embedded':
                return TemplateHandler::embedded();
        }

        return TemplateHandler::basic();
    }

    public function tester()
    {
        $info_whatsapp_business = [
            "verify_token" => config('services.whatsapp_business.verify_token'),
            "access_token" => config('services.whatsapp_business.access_token'),
            "api_version" => config('services.whatsapp_business.api_version'),
            "phone_number_id_whatsapp_business" => config('services.whatsapp_business.phone_number_id_whatsapp_business'),
        ];

        // dd($info_whatsapp_business);
        return $info_whatsapp_business;
    }

    /*
     * Provides simple interactive messages to a whatsapp client
     */
    public function interact(Request $request)
    {
        $phone = $request->input('From');
        $profile = $request->input('ProfileName');
        $body = $request->input('Body');

        $template = $this->getResponseTemplate($body);
        $message = sprintf($template, $profile);

        return $this->sendResponse($phone, $message);
    }

    public function handleChat($phone, $data)
    {
        $checkMessageType = $data["messages"][0];
        
        
      
        
        $timestamp = $checkMessageType['timestamp'];
        $whatsapp_no = $checkMessageType['from'];
        $count = Log::where('response', $timestamp)->where('location', $whatsapp_no)->count();
        if($count == 0)
        {
            $log = new Log();
            $log->response = $timestamp;
            $log->location = $whatsapp_no;
            $log->save();
            
            $log = new Log();
            $log->response = json_encode($data);
            $log->location = 'message from customer';
            $log->save();

            $chatSession = ChatSession::where(['phone' => $phone])->update(['waiting' => 1]);
            $name=$data['contacts'][0]['profile']['name'];
            $name=preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $name);
            
            if (isset($checkMessageType['type']) && $checkMessageType['type'] == "text") {
                $message_text_body = $data["messages"][0]['text']['body'];
                $message_text_body = strtolower($message_text_body);
                $data_to_send = ChatSession::getMessage($phone, $message_text_body);
                
                $log = new Log();
                $log->response = json_encode($data_to_send);
                $log->location = 'data to send';
                $log->save();
                
            }
    
            if (isset($checkMessageType['type']) && $checkMessageType['type'] == 'interactive' && $checkMessageType['interactive']['type'] == 'button_reply') {
                $buttonAction = $checkMessageType['interactive']['button_reply']['id'];
                $buttonAction = (int) $buttonAction;
                
                $whatsapp_no=$checkMessageType['from'];
                $title=$checkMessageType['interactive']['button_reply']['title'];
                $lead_check = WhatsappLead::where(['whatsapp_no' => $whatsapp_no]);
                if($lead_check->count()==1)
                {
                    $lead_data=$lead_check->first();
                    $lead_id=$lead_data->id;
                    $lead=WhatsappLead::find($lead_id);
    
                    if($title=='BUY' || $title=='SELL')
                    {
                        $lead->action_type=$title;
                    }
    
                    if($title=='Investment' || $title=='Self Use')
                    {
                        $lead->property_for=$title;
                    }
    
                    if($title=='Residential' || $title=='Commercial')
                    {
                        $lead->type=$title;
                    }
    
                    if($title=='Ready to Move' || $title=='Under Construction')
                    {
                        $lead->property_status=$title;
                    }
    
                    if($title=='Upto 35 Lacs' || $title=='Upto 75 Lacs' || $title=='More then 1 Cr')
                    {
                        $lead->budget=$title;
                    }
    
                    if($title=='Upto 1000 Sqft' || $title=='Upto 2000 Sqft' || $title=='More then 2000 Sqft')
                    {
                        $lead->size=$title;
                    }
                    $lead->name=$name;
                    $lead->save();
                }
                else
                {
                    $lead=new WhatsappLead();
                    if($title=='BUY' || $title=='SELL')
                    {
                        $lead->action_type=$title;
                    }
                    $lead->whatsapp_no=$whatsapp_no;
                    $lead->name=$name;
                    $lead->save();
                }
                $data_to_send = ChatSession::getMessage($phone, $buttonAction);
                $chatSession = ChatSession::where(['phone' => $phone])->update(['waiting' => 1]);
            }
            
            if ($data_to_send != null)
            {
                //$chatSession = ChatSession::getRecord($phone);
                // if($chatSession->waiting == 1)
                // {
                //     return $this->sendResponse($data_to_send);
                // }
                return $this->sendResponse($data_to_send);
            }
            
        }
    }

    public function verifyToken(Request $request)
    {
        $mode = $request->input("hub_mode");
        $token = $request->input("hub_verify_token");
        $challenge = $request->input("hub_challenge");
        if ($mode && $token) {
            if ($mode == "subscribe" && $token == config('services.whatsapp_business.verify_token')) {
                return $challenge;
            } else {
                return "Error";
            }
        }
    }

    public function sendMessageTe(Request $request)
    {

        $info_whatsapp_business = [
            "verify_token" => config('services.whatsapp_business.verify_token'),
            "access_token" => config('services.whatsapp_business.access_token'),
            "api_version" => config('services.whatsapp_business.api_version'),
            "phone_number_id_whatsapp_business" => config('services.whatsapp_business.phone_number_id_whatsapp_business'),
        ];
        $headers = ["Content-Type" => "application/json"];
        $token = config('services.whatsapp_business.access_token');

        if (isset($request->input('entry')[0]) && isset($request->input('entry')[0]["changes"][0]["value"]) && isset($request->input('entry')[0]["changes"][0]["value"]["contacts"][0]["wa_id"])) {
            $phone_no = $request->input('entry')[0]["changes"][0]["value"]["contacts"][0]["wa_id"];
            $data = $request->input('entry')[0]["changes"][0]["value"];
            $this->handleChat($phone_no, $data);

        }

        //$checkMessageType=$request->input('entry')[0]["changes"][0]["value"]["messages"][0];

        // if(isset($checkMessageType) && isset($checkMessageType['type']) && $checkMessageType['type']=='text')
        // {
        //     //send initial message
        //     $receptionData = [
        //         "phone_number_id" => $request->input('entry')[0]["changes"][0]["value"]["metadata"]["phone_number_id"],
        //         "from" => $request->input('entry')[0]["changes"][0]["value"]["messages"][0]["from"],
        //         "body" => $request->input('entry')[0]["changes"][0]["value"]["messages"][0]["text"]["body"],
        //         "other_number" => $request->input('entry')[0]["changes"][0]["value"]["contacts"][0]["wa_id"]
        //     ];

        //     if($chatSession->level==0)
        //     {

        //         $this->handleChat($receptionData["other_number"], '');

        //         $data_to_send = [
        //             "messaging_product" => "whatsapp",
        //             "recipient_type" => "individual",
        //             "type" => "interactive",
        //             "to" =>  $request->input('entry')[0]["changes"][0]["value"]["messages"][0]["from"],
        //             "interactive" => [
        //                 "type" => "button",
        //                 "body" => [
        //                     "text" => "Welcome to Key Property, Indias No.1 Real Estate Portal\n Choose Language:"
        //                 ],
        //                 "action" => [
        //                     "buttons" =>[
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 1,
        //                                 "title" => "HINDI"
        //                             ]
        //                         ],
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 2,
        //                                 "title" => "ENGLISH"
        //                             ]
        //                         ]
        //                     ]
        //                 ],
        //             ],
        //         ];
        //         $response = Http::withHeaders($headers)->post('https://graph.facebook.com/'. $info_whatsapp_business["api_version"]."/". $info_whatsapp_business["phone_number_id_whatsapp_business"].'/messages?access_token='.$token, $data_to_send);

        //     }

        // }

        // if(isset($checkMessageType) && isset($checkMessageType['type']) && $checkMessageType['interactive']['type']=='button_reply')
        // {
        //     //responding on action
        //     $receptionData = [
        //         "phone_number_id" => $request->input('entry')[0]["changes"][0]["value"]["metadata"]["phone_number_id"],
        //         "from" => $request->input('entry')[0]["changes"][0]["value"]["messages"][0]["from"],
        //         "other_number" => $request->input('entry')[0]["changes"][0]["value"]["contacts"][0]["wa_id"]
        //     ];

        //     $log = new Log();
        //     $log->response = json_encode($checkMessageType['interactive']['button_reply']['id']);
        //     $log->save();

        //     $buttonAction=@$checkMessageType['interactive']['button_reply']['id'];
        //     $buttonAction=(int)$buttonAction;

        //     if($buttonAction==1)
        //     {
        //           //$chatSession = ChatSession::getRecord($receptionData["other_number"]);
        //         $data_to_send = [
        //             "messaging_product" => "whatsapp",
        //             "recipient_type" => "individual",
        //             "type" => "interactive",
        //             "to" =>  $request->input('entry')[0]["changes"][0]["value"]["messages"][0]["from"],
        //             "interactive" => [
        //                 "type" => "button",
        //                 "body" => [
        //                     "text" => "You Choose *BUY*\nNow Choose *Property Type:*\n"
        //                 ],
        //                 "action" => [
        //                     "buttons" =>[
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 3,
        //                                 "title" => "FLAT"
        //                             ]
        //                         ],
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 4,
        //                                 "title" => "HOUSE"
        //                             ]
        //                         ]
        //                     ]
        //                 ],
        //             ],
        //         ];
        //         $response = Http::withHeaders($headers)->post('https://graph.facebook.com/'. $info_whatsapp_business["api_version"]."/". $info_whatsapp_business["phone_number_id_whatsapp_business"].'/messages?access_token='.$token, $data_to_send);
        //     }

        //     if($buttonAction==2)
        //     {
        //           //$chatSession = ChatSession::getRecord($receptionData["other_number"]);
        //         $data_to_send = [
        //             "messaging_product" => "whatsapp",
        //             "recipient_type" => "individual",
        //             "type" => "interactive",
        //             "to" =>  $request->input('entry')[0]["changes"][0]["value"]["messages"][0]["from"],
        //             "interactive" => [
        //                 "type" => "button",
        //                 "body" => [
        //                     "text" => "You Choose *RENT*\nNow Choose *Property Type:*\n"
        //                 ],
        //                 "action" => [
        //                     "buttons" =>[
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 3,
        //                                 "title" => "FLAT"
        //                             ]
        //                         ],
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 4,
        //                                 "title" => "HOUSE"
        //                             ]
        //                         ]
        //                     ]
        //                 ],
        //             ],
        //         ];
        //         $response = Http::withHeaders($headers)->post('https://graph.facebook.com/'. $info_whatsapp_business["api_version"]."/". $info_whatsapp_business["phone_number_id_whatsapp_business"].'/messages?access_token='.$token, $data_to_send);
        //     }

        //      if($buttonAction==3)
        //     {
        //           //$chatSession = ChatSession::getRecord($receptionData["other_number"]);
        //         $data_to_send = [
        //             "messaging_product" => "whatsapp",
        //             "recipient_type" => "individual",
        //             "type" => "interactive",
        //             "to" =>  $request->input('entry')[0]["changes"][0]["value"]["messages"][0]["from"],
        //             "interactive" => [
        //                 "type" => "button",
        //                 "body" => [
        //                     "text" => "You Choose *FLAT*\nNow Choose *Budget:*\n"
        //                 ],
        //                 "action" => [
        //                     "buttons" =>[
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 5,
        //                                 "title" => "OPTION 1 FOR FLAT"
        //                             ]
        //                         ],
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 6,
        //                                 "title" => "OPTION 2 FOR FLAT"
        //                             ]
        //                         ]
        //                     ]
        //                 ],
        //             ],
        //         ];
        //         $response = Http::withHeaders($headers)->post('https://graph.facebook.com/'. $info_whatsapp_business["api_version"]."/". $info_whatsapp_business["phone_number_id_whatsapp_business"].'/messages?access_token='.$token, $data_to_send);
        //     }

        //     if($buttonAction==4)
        //     {
        //           //$chatSession = ChatSession::getRecord($receptionData["other_number"]);
        //         $data_to_send = [
        //             "messaging_product" => "whatsapp",
        //             "recipient_type" => "individual",
        //             "type" => "interactive",
        //             "to" =>  $request->input('entry')[0]["changes"][0]["value"]["messages"][0]["from"],
        //             "interactive" => [
        //                 "type" => "button",
        //                 "body" => [
        //                     "text" => "You Choose *HOUSE*\nNow Choose *Budget:*\n"
        //                 ],
        //                 "action" => [
        //                     "buttons" =>[
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 7,
        //                                 "title" => "OPTION 1 FOR HOUSE"
        //                             ]
        //                         ],
        //                         [
        //                             "type" => "reply",
        //                             "reply" =>  [
        //                                 "id" => 8,
        //                                 "title" => "OPTION 2 FOR HOUSE"
        //                             ]
        //                         ]
        //                     ]
        //                 ],
        //             ],
        //         ];
        //         $response = Http::withHeaders($headers)->post('https://graph.facebook.com/'. $info_whatsapp_business["api_version"]."/". $info_whatsapp_business["phone_number_id_whatsapp_business"].'/messages?access_token='.$token, $data_to_send);
        //     }
        // }
    }
}
