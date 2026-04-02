<?php

namespace App\Imports;

use App\Models\User;
use App\Models\ProfileSetting;
use Maatwebsite\Excel\Concerns\ToModel;
use Helper;
use Illuminate\Support\Facades\Hash;

class ImportUsers implements ToModel
{
  /**
  * @param array $row
  *
  * @return \Illuminate\Database\Eloquent\Model|null
  */
  public function model(array $row)
  {
      if(isset($row[1]))
      {
        $user = new User();
        $user->role_id =  $row[0];
        $user->name =  $row[1];
        $user->email = $row[2];
        $user->city = $row[3];
        $user->phone = $row[4];
        $user->password = Hash::make($row[6]); // Assuming $row[5] contains the password value
        $user->is_allowed_posting = $row[7]; // Assuming $row[6] contains the is_allowed_posting value
        $user->is_allowed_user = $row[8]; // Assuming $row[7] contains the is_allowed_user value
        $user->status = 1; // Assuming the default status is 1
        $user->save();


        $profile = new ProfileSetting();
        $profile->user_id =  $user->id;
        $profile->contact = $row[4];
        $profile->whatsapp =  $row[5];
        $profile->contact_name = $row[1];
        $profile->latitude = $row[9];
        $profile->longitude = $row[10];
        $profile->address = $row[11];
        $profile->website = $row[12];
        $profile->business_name = $row[13];
        if(isset($row[14]))
        {
             $profile->remote_image = $row[14];
        }
       
        $profile->save();
        return $user;
      }
  }
}
