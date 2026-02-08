<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('index');
    }

    // ------------- SAVE CONTACT DETAILS ------------------
    public function saveContactMe()
    {
        $db = db_connect();

        $name = $this->request->getPost('name');
        $designation = $this->request->getPost('designation');
        $mail = $this->request->getPost('mail');
        $phone = $this->request->getPost('phone');
        $message = $this->request->getPost('message');


        $data = [
            "full_name" => $name,
            "designation" => $designation,
            "email" => $mail,
            "phone" => $phone,
            "message" => $message,
        ];

        $dbrequest = $db->table("digital_contact_messages")->insert($data);

        if ($dbrequest) {
            return $this->response->setJSON(["status" => "success", "message" => "Contact Form Submited Successfully"]);
        }
        return $this->response->setJSON(["status" => "error", "message" => "fail to send Contact Form"]);
    }

    public function saveFieldCapture()
    {
        $lat = $this->request->getPost('lat');
        $lng = $this->request->getPost('lng');

        // 🔥 Call OpenStreetMap safely from backend
        $url = "https://nominatim.openstreetmap.org/reverse?lat={$lat}&lon={$lng}&format=json";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'User-Agent: DigitalCard/1.0 (contact@gighz.in)'
            ]
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        $address = $data['display_name'] ?? 'Unknown location';

        // Image upload
        $img = $this->request->getFile('image');
        $name = $img->getRandomName();
        $img->move('assets/uploads/captures', $name);

        db_connect()->table('digital_field_captures')->insert([
            'image' => $name,
            'location' => $address,
            'latitude' => $lat,
            'longitude' => $lng,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON(['status' => 'ok']);
    }


    public function feildCaptureList()
    {
        // Get page from request (AJAX)
        $page = (int) ($this->request->getGet('page') ?? 1);
        $limit = 4;
        $offset = ($page - 1) * $limit;

        $db = db_connect();

        // Total records
        $total = $db->table('digital_field_captures')->countAll();

        // Fetch paginated records
        $rows = $db->table('digital_field_captures')
            ->orderBy('id', 'DESC')
            ->get($limit, $offset)
            ->getResult();

        // Build HTML
        $html = '';
        foreach ($rows as $r) {

            $imageUrl = base_url('assets/uploads/captures/' . $r->image);
            $location = esc($r->location);
            $date     = date('m/d/Y | h:i A', strtotime($r->created_at));

            $html .= "
                        <div class='grid-item'>
                            <div class='capture-card'>
                                <div class='image-wrapper'>
                                    <img 
                                        src='{$imageUrl}'
                                        alt='Capture'
                                        class='capture-img'
                                        data-location='{$location}'
                                        data-date='{$date}'
                                    >
                                </div>
                                <div class='info'>
                                    <div class='location-box'>
                                        <span class='pin-icon'>📍</span>
                                        <p class='location-text'>{$location}</p>
                                    </div>
                                    <div class='date-time'>{$date}</div>
                                </div>
                            </div>
                        </div>";
        }


        // Total pages
        $totalPages = (int) ceil($total / $limit);

        // Return JSON (NO pagination HTML here)
        return $this->response->setJSON([
            'html'          => $html,
            'current_page'  => $page,
            'total_pages'   => $totalPages
        ]);
    }

    public function feildCaptureAll()
    {
        $db = db_connect();

        $rows = $db->table('digital_field_captures')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResult();

        $data = [];

        foreach ($rows as $r) {
            $data[] = [
                'src'      => base_url('assets/uploads/captures/' . $r->image),
                'location' => $r->location,
                'date'     => date('m/d/Y | h:i A', strtotime($r->created_at))
            ];
        }

        return $this->response->setJSON($data);
    }
}
