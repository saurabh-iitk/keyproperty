<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\ChatSessionResponseHandler;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Ramsey\Uuid\Uuid; 
use Haruncpi\LaravelIdGenerator\IdGenerator;
use App\Models\paiements;
use App\Models\Log;
use App\Models\WhatsappLead;

 
class ChatSession extends Model
{

    protected $table = "cb_chat_sessions";
    protected $fillable = ['phone', 'language', 'level', 'prev_response', 'waiting'];



    public static function getRecord($phone)
    {
        $chatSession = self::where(['phone' => $phone])->first();

        if (!$chatSession) {
            $chatSession = self::create([
                'phone' => $phone,
                'level' => 0
            ]);
        }
        return $chatSession;
    }

    public static function getLeadRecord($whatsapp_no)
    {
        $chatLead = WhatsappLead::where(['whatsapp_no' => $whatsapp_no])->first();

        if (!$chatLead) {
            $chatLead = WhatsappLead::create([
                'whatsapp_no' => $whatsapp_no
            ]);
        }
        return $chatLead;
    }

    public static function getMessage($phone, $user_input)
    {
        $user_input=strtolower($user_input);
        $user_input=trim($user_input);
        $chatSession = self::getRecord($phone);
        // $chatSession = $chatSession->where('waiting', 1);
       
        $chatLead = self::getLeadRecord($phone);
 

        if($chatSession->level==16 || $chatSession->level==43)
        {
            $chatLead->update(['city' => $user_input]);
        }

        if($chatSession->level==17)
        {
            $chatLead->update(['locality' => $user_input]);
        }

        if($chatSession->level==45)
        {
            $chatLead->update(['project_name' => $user_input]);
        }

        if($chatSession->level==46)
        {
            $chatLead->update(['sq_ft_plot' => $user_input]);
        }

        if($chatSession->level==47)
        {
            $chatLead->update(['sq_ft_construction' => $user_input]);
        }

        if($chatSession->level==48)
        {
            $chatLead->update(['demand_price' => $user_input]);
        }

        if($user_input == "restart")
        {
           $chatSession->update(['level' => 0,  'prev_response' => 0]);
           return self::defaultResponse($phone);
        }

        elseif($user_input == "exit")
        {
           $chatSession->update(['level' => 0,  'prev_response' => 0]);
            return self::exit($phone);
        }

        elseif($chatSession->level == 0 && $chatSession->prev_response == 0 && (int)$user_input>0)
        {
            $chatSession->update(['level' => $user_input,  'prev_response' => $chatSession->level]);
            return self::levelResponse($chatSession->level, $phone);
        }

        elseif($chatSession->level == 0 && $chatSession->prev_response == 0 &&  $user_input != "hi")
        {
           $chatSession->update(['level' => 0,  'prev_response' => 0]);
           return self::defaultResponse($phone);
        }

        elseif($chatSession->level == 0 && $chatSession->prev_response == 0 &&  $user_input == "hi")
        {
           $chatSession->update(['level' => 2,  'prev_response' => 1,  'waiting' => 1]);
           return self::levelResponse($chatSession->level, $phone);
        }

        elseif($chatSession->level > 1 && $chatSession->level < 55 &&  $user_input > 1 && $user_input < 55 && $user_input != 19 && $user_input != 50)
        {
            $chatSession->update(['level' => $user_input,  'prev_response' => $chatSession->level]);
            return self::levelResponse($chatSession->level, $phone);
        }

        elseif($chatSession->level > 13 || $chatSession->level < 20 || $chatSession->level>40)
        {
            $increment=1;
            if($chatSession->level == 14  || $chatSession->level == 41)
            {
                $increment=3;
            }
            
            if($chatSession->level == 15  || $chatSession->level == 42)
            {
                $increment=2;
            }

            $chatSession->update(['level' => $chatSession->level+$increment,  'prev_response' => $chatSession->level]);

            $level_to_send=$chatSession->level;

            if($chatSession->level==19 || $chatSession->level==50)
            {
                $chatSession->update(['level' => 1,  'prev_response' => 0]);
            }
            return self::levelResponse($level_to_send, $phone);
        }
        else
        {
           
        }
        
    }

    public static function chooseLanguage($phone)
    {
        $response = [
            "messaging_product" => "whatsapp",
            "recipient_type" => "individual",
            "type" => "interactive",
            "to" =>  $phone,
            "interactive" => [
                "type" => "button",
                "body" => [
                    "text" => "Choose Language:"
                ],
                "action" => [
                    "buttons" =>[
                        [
                            "type" => "reply",
                            "reply" =>  [
                                "id" => 1,
                                "title" => "HINDI"
                            ]
                        ],
                        [
                            "type" => "reply",
                            "reply" =>  [
                                "id" => 2,
                                "title" => "ENGLISH"
                            ]
                        ]
                    ]
                ],
            ],
        ];

        return $response;
    }

    public static function defaultResponse($phone)
    {
        $response = [
            "messaging_product" => "whatsapp",
            "to" =>  $phone,
            "text" => [
                "body" => "Welcome to Key Property,\nIndias No.1 Real Estate Portal.\nSay *Hi* to start chat.\nSay *Restart* to Restart chat anytime.\nSay *Exit* to Exit anytime."
            ]
        ];
        return $response;
    }


    public static function exit($phone)
    {
        $response = [
            "messaging_product" => "whatsapp",
            "to" =>  $phone,
            "text" => [
                "body" => "Thanks."
            ]
        ];
        return $response;
    }


    public static function askName($phone)
    {
        $response = [
            "messaging_product" => "whatsapp",
            "to" =>  $phone,
            "text" => [
                "body" => "What is your Name"
            ]
        ];
        return $response;
    }

    public static function generateReference() {
        $mytime = "VOTE-".Carbon::now()->format('dmYhms');
        // dd($mytime);
        return $mytime;
    }

    public static function levelResponse($level, $phone) {
       
        switch ($level) {
            # Default Case
            case 0:
                $response = self::chooseLanguage($phone);
                break;

            #CHOOSE HINDI - NOW CHOOSE BUY/SELL
            case 1:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "आप क्या करना चाहते हैं?"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 101,
                                        "title" => "खरीदना"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 102,
                                        "title" => "बेचना"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #CHOOSE ENGLISH -  NOW CHOOSE BUY/SELL
            case 2:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*For:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 30,
                                        "title" => "BUY"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 44,
                                        "title" => "SELL"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #Choose Buy, Now Choose - Investment or Self Use
            case 30:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*For:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 5,
                                        "title" => "Investment"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 6,
                                        "title" => "Self Use"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #Choose Investment, Now Choose - Property Type: Resendential / Commercial
            case 5:
            #Choose Self Use, Now Choose - Property Type:  Resendential / Commercial
            case 6:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*Property Type:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 7,
                                        "title" => "Residential"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 8,
                                        "title" => "Commercial"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #Choose Residential, Now Choose - Property Status: Ready to Move / Under Construction
            case 7:
            #Choose Commercial, Now Choose - Property Status: Ready to Move / Under Construction
            case 8:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*Property Status:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 9,
                                        "title" => "Ready to Move"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 10,
                                        "title" => "Under Construction"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #Choose Ready to Move, Now Choose - Budget: 35Lacs / 50Lacs / 1 Cr+
            case 9:
            #Choose Under Construction, Now Choose - Budget: 35Lacs / 50Lacs / 1 Cr+
            case 10:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*Choose Budget:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 11,
                                        "title" => "Upto 35 Lacs"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 12,
                                        "title" => "Upto 75 Lacs"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 13,
                                        "title" => "More then 1 Cr"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #Property Size - Upto 1000 Sqft / Upto 2000 Sf ft / More then 2000 Sqft 
            case 11:
            #Choose Size - Upto 1000 Sqft / Upto 2000 Sf ft / More then 2000 Sqft 
            case 12:
            #Choose Size - Upto 1000 Sqft / Upto 2000 Sf ft / More then 2000 Sqft 
            case 13:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*Choose Area:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 14,
                                        "title" => "Upto 1000 Sqft"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 15,
                                        "title" => "Upto 2000 Sqft"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 16,
                                        "title" => "More then 2000 Sqft"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #Choose Budget - Now Type Your City
            case 14:
            case 15:
            case 16:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "Your City Name:"
                    ]
                ];
                break;

            case 17:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "Your Locality / Colony:"
                    ]
                ];
                break;

            case 18:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "Your Name:"
                    ]
                ];
                break;
                
            case 19:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "Thank you for contacting us, we are working on your requirement."
                    ]
                ];
                break;


            #Choose Sell, Now Choose - Investment or Self Use
            case 31:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*Purpose:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 32,
                                        "title" => "For Investment"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 33,
                                        "title" => "For Self Use"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;


            #Choose Property Type - Resendential or Commercial
            case 32:
            #Choose Property Type - Resendential or Commercial
            case 33:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*Property Type:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 34,
                                        "title" => "Residential"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 35,
                                        "title" => "Commercial"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;



            #Choose Property Status - Ready to Move or Under Construction
            case 34:
            #Choose Property Status - Ready to Move or Under Construction
            case 35:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*Property Status:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 36,
                                        "title" => "Ready to Move"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 37,
                                        "title" => "Under Construction"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #Choose Budget - 35Lacs / 50Lacs / 1 Cr+
            case 36:
            #Choose Budget - 35Lacs / 50Lacs / 1 Cr+
            case 37:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*Choose Budget:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 38,
                                        "title" => "Upto 35 Lacs"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 39,
                                        "title" => "Upto 75 Lacs"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 40,
                                        "title" => "More then 1 Cr"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #Property Size - Upto 1000 Sqft / Upto 2000 Sf ft / More then 2000 Sqft 
            case 38:
            #Choose Budget - Upto 1000 Sqft / Upto 2000 Sf ft / More then 2000 Sqft 
            case 39:
            #Choose Budget - Upto 1000 Sqft / Upto 2000 Sf ft / More then 2000 Sqft 
            case 40:
                $response = [
                    "messaging_product" => "whatsapp",
                    "recipient_type" => "individual",
                    "type" => "interactive",
                    "to" =>  $phone,
                    "interactive" => [
                        "type" => "button",
                        "body" => [
                            "text" => "*Choose Budget:*\n"
                        ],
                        "action" => [
                            "buttons" =>[
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 41,
                                        "title" => "Upto 1000 Sqft"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 42,
                                        "title" => "Upto 2000 Sqft"
                                    ]
                                ],
                                [
                                    "type" => "reply",
                                    "reply" =>  [
                                        "id" => 43,
                                        "title" => "More then 2000 Sqft"
                                    ]
                                ]
                            ]
                        ],
                    ],
                ];
                break;

            #Choose Budget - Now Type Your City
            case 41:
            case 42:
            case 43:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "Your City Name:"
                    ]
                ];
                break;

            case 44:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "Your City Name:"
                    ]
                ];
                break;

            case 45:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone, 
                    "text" => [
                        "body" => "Your Project / Colony Name:"
                    ]
                ];
                break;

            

            case 46:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "SQ FT Plot:"
                    ]
                ];
                break;

            case 47:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "SQ FT Construction:"
                    ]
                ];
                break;

            case 48:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "Demand Price:"
                    ]
                ];
                break;

            case 49:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "Your Name:"
                    ]
                ];
                break;
                
            case 50:
                $response = [
                    "messaging_product" => "whatsapp",
                    "to" =>  $phone,
                    "text" => [
                        "body" => "Thank you for contacting us, we are working on your requirement.\nCustomer Care +91-12345678\n\nTeam *Key Property*"
                    ]
                ];
                break;

            default:
                $response = NULL;
                break;
        }

        
        return $response;
    }


    public  function getMessage1($user_input)
    {
        $user_input = strtolower($user_input);


        // Handle First request in the session
        if ($this->level === 0) {
            $this->update(['level' => 1]);
            return ChatSessionResponseHandler::defaultResponse();
        }

        // Handle 2nd request in the session
        if ($this->level === 1) {
            if ($user_input != "1" && $user_input != "2") {
                return ChatSessionResponseHandler::defaultResponse();
            }

            $this->update(['language' => $user_input, 'level' => 2]);
            return ChatSessionResponseHandler::level1Response($this->language);
        }

        // handle 3rd request in session
        if ($this->level === 2) {
            if ($user_input == '*') {
                $this->update(['level' => 1]);
                return ChatSessionResponseHandler::level1Response($this->language);
            }

            if ($user_input !== "1" && $user_input != "2") {
                return ChatSessionResponseHandler::level1Response($this->language);
            }

            $this->update(['level' => 3, 'prev_response' => $user_input]);

            switch ($user_input) {
                case '1':
                    return ChatSessionResponseHandler::level2_1Response($this->language);
                case '2':
                    return ChatSessionResponseHandler::level2_2Response($this->language);
                default:
                    return 'Failed to send you a proper message!Try again later';
            }
        }

        if ($this->level === 3) {
            if ($user_input == '*') {
                $this->update(['level' => 2]);
                return ChatSessionResponseHandler::level1Response($this->language);
            }


            if (!in_array($user_input, ["1", "2", "3"])) {
                switch ($this->prev_response) {
                    case '1':
                        return ChatSessionResponseHandler::level2_1Response($this->language);
                    case '2':
                        return ChatSessionResponseHandler::level2_2Response($this->language);
                    default:
                        return 'Failed to send you a proper message.Try again later!';
                }
            }

            $this->update(['level' => 4]);


            if ($this->prev_response == '1') {
                switch ($user_input) {
                    case '1':
                        return ChatSessionResponseHandler::level3_1_1Response($this->language);
                    case '2':
                        return ChatSessionResponseHandler::level3_1_2Response($this->language);
                    case '3':
                        return ChatSessionResponseHandler::level3_1_3Response($this->language);
                }
            } elseif ($this->prev_response == '2') {
                switch ($user_input) {
                    case '1':
                        return ChatSessionResponseHandler::level3_2_1Response($this->language);
                    case '2':
                        return ChatSessionResponseHandler::level3_2_2Response($this->language);
                    case '3':
                        return ChatSessionResponseHandler::level3_2_3Response($this->language);
                }
            }

        }

        if ($this->level === 4) {
            if ($user_input == '#') {
                $this->update(['level' => 1, 'prev_response' => null]);
                return ChatSessionResponseHandler::defaultResponse();
            }

            if ($this->language == 1) {
                return "Please enter *#* to restart.";
            }

            return "Tsindikani *#* kuti muyambilenso.";

        }
    }

    public static function getLevel1($level) {
    }
}