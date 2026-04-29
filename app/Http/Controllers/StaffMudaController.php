<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Staffmud;
use GuzzleHttp\Promise\Create;

class StaffMudaController extends Controller
{
    public function index()
    {
        $datas = Staffmud::paginate(10);

        return view("admin.staffmuda.index", [
            'datas' => $datas
        ]);
    }

    public function destroy($id)
    {

        $data = Staffmud::findOrFail($id);
        if (!$data) {
            return redirect()->route('admin.dashboard.staffmuda')->with('success', 'Data tidak ditemukan');
        }
        $data->delete();
        return redirect()->route('admin.dashboard.staffmuda')->with('success', 'Data berhasil dihapus');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:255',
            'pilsatu' => 'required|string|max:255',
            'pildua' => 'required|string|max:255',
            'link' => 'required|string',            
        ]);

        $alreadyRegistered = Staffmud::where('nim', $validate['nim'])->exists();
        
       if ($alreadyRegistered) {
            return redirect()->route('kegiatan')
                ->with('error', 'Anda sudah daftar Staff Muda');
        }

        $data = Staffmud::create($validate);

        return redirect()->route('kegiatan')
            ->with('success', 'Anda berhasil daftar Staff Muda!');
    }
}
