<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MutiaraHikmah;
use Illuminate\Http\JsonResponse;

class MutiaraController extends Controller
{
    /**
     * Return list of mutiara hikmah quotes.
     * Fallback to high-quality quotes list if database is empty.
     */
    public function index(): JsonResponse
    {
        $quotes = MutiaraHikmah::orderBy('created_at', 'desc')->get();

        if ($quotes->isEmpty()) {
            $fallback = [
                [
                    'id' => 1,
                    'quote' => 'Barangsiapa yang menuntut ilmu untuk mendebat orang-orang bodoh, atau untuk menyombongkan diri di hadapan para ulama, atau untuk menarik perhatian manusia, maka Allah akan memasukkannya ke dalam neraka.',
                    'author' => 'HR. Tirmidzi'
                ],
                [
                    'id' => 2,
                    'quote' => 'Ilmu itu bukanlah dengan banyaknya meriwayatkan (hafalan), melainkan ilmu itu adalah cahaya yang Allah letakkan di dalam hati.',
                    'author' => 'Imam Malik bin Anas'
                ],
                [
                    'id' => 3,
                    'quote' => 'Bila engkau ingin tahu tingkat keimananmu, perhatikanlah caramu memperlakukan orang lain ketika engkau sedang marah.',
                    'author' => 'Imam Al-Ghazali'
                ],
                [
                    'id' => 4,
                    'quote' => 'Barangsiapa yang tidak tahan menanggung lelahnya belajar, maka ia harus menahan perihnya kebodohan.',
                    'author' => 'Imam Asy-Syafii'
                ],
                [
                    'id' => 5,
                    'quote' => 'Janganlah engkau menuntut ilmu melainkan karena tiga hal: untuk mendekatkan diri kepada Allah, menghilangkan kebodohan dari dirimu, dan mengamalkannya.',
                    'author' => 'Imam Sufyan Ats-Tsauri'
                ],
                [
                    'id' => 6,
                    'quote' => 'Obat hati itu ada lima perkara: membaca Al-Qur\'an dengan tadabur, mengosongkan perut (berpuasa), mendirikan shalat malam (tahajjud), merendahkan diri di hadapan Allah di sepertiga malam, dan bermajelis dengan orang-orang shalih.',
                    'author' => 'Imam Ibrahim Al-Khawwas'
                ],
                [
                    'id' => 7,
                    'quote' => 'Bila hati dipenuhi dengan kecintaan kepada dunia, maka nasehat tidak akan mempan baginya, laksana air yang mengalir di atas batu licin.',
                    'author' => 'Syaikh Fudhail bin Iyadh'
                ],
            ];
            
            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil data mutiara hikmah (fallback data)',
                'data' => $fallback
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil mengambil data mutiara hikmah',
            'data' => $quotes
        ]);
    }
}
