<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Profile extends BaseController
{
    public function index()
    {
        $user = (new UserModel())->find(session()->get('user_id'));

        if (!$user) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Akun tidak ditemukan. Silakan login kembali.');
        }

        return view('customer/profile', ['user' => $user]);
    }

    public function update()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'province' => 'required|max_length[100]',
            'city' => 'required|max_length[100]',
            'district' => 'required|max_length[100]',
            'village' => 'required|max_length[100]',
            'address_description' => 'required|min_length[5]|max_length[1000]',
            'whatsapp' => 'required|min_length[9]|max_length[24]',
            'map_url' => 'permit_empty|max_length[2048]|valid_url',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/customer/profile')
                ->withInput()
                ->with('profile_errors', $this->validator->getErrors());
        }

        $userId = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $addressInputs = [
            'province' => trim((string) $this->request->getPost('province')),
            'city' => trim((string) $this->request->getPost('city')),
            'district' => trim((string) $this->request->getPost('district')),
            'village' => trim((string) $this->request->getPost('village')),
            'address_description' => trim((string) $this->request->getPost('address_description')),
        ];
        if (in_array('', $addressInputs, true)) {
            return redirect()->to('/customer/profile')
                ->withInput()
                ->with('profile_error', 'Provinsi, kota, kecamatan, desa, dan deskripsi alamat wajib diisi.');
        }

        $whatsappInput = trim((string) $this->request->getPost('whatsapp'));
        if (preg_match('/\A[+0-9().\s-]+\z/', $whatsappInput) !== 1) {
            return redirect()->to('/customer/profile')
                ->withInput()
                ->with('profile_error', 'Nomor WhatsApp hanya boleh berisi angka dan tanda pemisah nomor.');
        }
        $whatsapp = preg_replace('/\D+/', '', $whatsappInput);
        if (preg_match('/\A[0-9]{9,15}\z/', $whatsapp) !== 1) {
            return redirect()->to('/customer/profile')
                ->withInput()
                ->with('profile_error', 'Nomor WhatsApp harus berisi 9 sampai 15 digit.');
        }

        $mapUrl = trim((string) $this->request->getPost('map_url'));
        if ($mapUrl !== '') {
            $mapUrlParts = parse_url($mapUrl);
            $allowedMapHosts = [
                'google.com',
                'www.google.com',
                'google.co.id',
                'www.google.co.id',
                'maps.google.com',
                'maps.app.goo.gl',
                'goo.gl',
            ];
            if (
                $mapUrlParts === false
                || strtolower((string) ($mapUrlParts['scheme'] ?? '')) !== 'https'
                || !in_array(strtolower((string) ($mapUrlParts['host'] ?? '')), $allowedMapHosts, true)
            ) {
                return redirect()->to('/customer/profile')
                    ->withInput()
                    ->with('profile_error', 'Gunakan tautan Google Maps yang valid dan diawali HTTPS.');
            }
        }

        $province = $addressInputs['province'];
        $city = $addressInputs['city'];
        $district = $addressInputs['district'];
        $village = $addressInputs['village'];
        $addressDescription = $addressInputs['address_description'];
        $data = [
            'name' => trim((string) $this->request->getPost('name')),
            'province' => $province,
            'city' => $city,
            'district' => $district,
            'village' => $village,
            'address_description' => $addressDescription,
            'whatsapp' => $whatsapp,
            'map_url' => $mapUrl !== '' ? $mapUrl : null,
            'address' => sprintf(
                'Desa/Kelurahan %s, Kecamatan %s, %s, Provinsi %s. %s',
                $village,
                $district,
                $city,
                $province,
                $addressDescription
            ),
        ];

        $image = $this->request->getFile('profile_image');
        if ($image && $image->getError() !== UPLOAD_ERR_NO_FILE) {
            $imageRules = [
                'profile_image' => 'uploaded[profile_image]|is_image[profile_image]|mime_in[profile_image,image/jpeg,image/png,image/webp]|max_size[profile_image,2048]',
            ];
            if (!$this->validate($imageRules)) {
                return redirect()->to('/customer/profile')
                    ->withInput()
                    ->with('profile_error', 'Foto harus berupa JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.');
            }

            $uploadPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'profiles';
            if (!is_dir($uploadPath) && !mkdir($uploadPath, 0755, true) && !is_dir($uploadPath)) {
                throw new \RuntimeException('Folder upload foto profil tidak dapat dibuat.');
            }

            $imageName = $image->getRandomName();
            $image->move($uploadPath, $imageName);
            $data['profile_image'] = $imageName;
        }

        $userModel->update($userId, $data);
        session()->set('name', $data['name']);

        return redirect()->to('/customer/profile')->with('profile_success', 'Profil berhasil diperbarui.');
    }

    public function changePassword()
    {
        $userId = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);
        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $currentPassword = (string) $this->request->getPost('current_password');
        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->to('/customer/profile')->with('password_error', 'Password saat ini tidak sesuai.');
        }

        $rules = [
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/customer/profile')
                ->with('password_errors', $this->validator->getErrors());
        }

        $userModel->update($userId, [
            'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/customer/profile')->with('password_success', 'Password berhasil diganti.');
    }
}
