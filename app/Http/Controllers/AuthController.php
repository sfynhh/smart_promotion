<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
   
    public function index()
    {   
        $rules = [
            'email' => 'required|email|unique:client,email',
            'password' => 'required|min:6',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
        ];

        $messages = [
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'client.unique' => 'Email sudah terdaftar, silakan gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus :min karakter.',
            'firstname.required' => 'Firstname wajib diisi.',
            'firstname.string' => 'Firstname harus berupa string.',
            'firstname.max' => 'Firstname maksimal :max karakter.',
            'lastname.required' => 'Lastname wajib diisi.',
            'lastname.string' => 'Lastname harus berupa string.',
            'lastname.max' => 'Lastname maksimal :max karakter.',
        ];

        $validation = $this->validator->make($this->request->all(), $rules, $messages);

        if ($validation->fails()) {
            $res = response()->json([
                'status' => 'failed',
                'errors' => $validation->errors(),
                'all_request' => $_POST
            ]);
        }else{
          try {
                $idClient = $this->clientModel->makeUniquId('CL');
                $username = explode('@', $this->request->post('email'))[0];

                $dataClient = [
                    'id_client' => $idClient,
                    'email' => $this->request->post('email'),
                    'full_name_client' => $this->request->post('firstname').' '.$this->request->post('lastname'),
                    'status_client' => 'active',
                ];

        
                $this->clientModel->create($dataClient);

                $dataUser = [
                    'id_user' => $this->str->uuid()->toString(),
                    'username' => $username,
                    'email_user' => $this->request->post('email'),
                    'password' => Hash::make($this->request->post('password')),
                    'id_client_fk' => $idClient, 
                    'role' => 'member',
                ];
                $this->userModel->create($dataUser);

                $res = response()->json([
                    'status' => 'ok',
                    'message' => 'Registrasi berhasil. Silakan login.',
                ]);
            } catch (\Exception $e) {
                $res = response()->json([
                    'status' => 'failed',
                    'message' => 'Terjadi kesalahan saat registrasi: ' . $e->getMessage(),
                ]);
            }

            return $res;

        }

    }


    public function loginProcess()
    {
        $validator = $this->validator->make($this->request->all(), [
                'email' => 'required',
                'password' => 'required|min:6',
            ]);


        if ($validator->fails()) {
            $res = response()->json([
                'status' => 'failed',
                'errors' => $validator->errors(),
            ]);
        }else{
            // Menentukan apakah login menggunakan email atau username
                $loginType = filter_var($this->request->email, FILTER_VALIDATE_EMAIL) ? 'email_user' : 'username';
                $credentials = [
                    $loginType => $this->request->email,
                    'password' => $this->request->password
                ];
                    
                // print_r($credentials);
                if (Auth::attempt($credentials)) {
                  
                    $user = Auth::user();

                     $client = $user->client;
                     
                    //  dd($user->client->setting_rule);

                         if ($client) {

                            $res = response()->json([
                                'status' => 'succeess',
                                'message' => 'Loginn successfully.',
                            ]);

                            // dd(session()->all());
                        }else{
                            // Handle case where client is not found
                            Auth::logout();
                            $res = response()->json([
                                'status' => 'fail',
                                'message' => 'Data not found for the user.',
                            ], 401);
                        }
            
                }else{
                     $res = response()->json([
                        'status' => 'fail',
                        'message' => 'Wrong username/email or password.',
                    ], 401);
                }

            

        }

        return $res;
    }

     public function logout()
    {
        Auth::logout();
        $this->request->session()->invalidate();
        $this->request->session()->regenerateToken();
        
        return redirect('/');
    }

}