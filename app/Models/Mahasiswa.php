<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Mahasiswa extends Model
{
 use HasFactory;

 /**
 * Nama tabel di database
 */
 protected $table = 'mahasiswa';
 /**
 * Kolom yang boleh diisi mass-assignment
 */
 protected $fillable = [
 'npm',
 'nama',
 'alamat',
 'jurusan',
 

 ];
 /**
 * Casting tipe data
 */
 protected $casts = [
 'tanggal_lahir' => 'date',
 'ipk' => 'decimal:2',
 ];
 /**
 * Accessor untuk label jurusan
 */
 public function getJurusanLabelAttribute()
 {
 return $this->jurusan === 'Teknik Informatika' ? 'Teknik Informatika' :
 ($this->jurusan === 'Sistem Informasi' ? 'Sistem Informasi' :
 ($this->jurusan === 'Bisnis Digital' ? 'Bisnis Digital' :
 ($this->jurusan === 'Sains Data' ? 'Sains Data' : '')));
 }
 /**
 * Accessor untuk URL foto
 */
 public function getFotoUrlAttribute()
 {
 if ($this->foto) {
 return asset('storage/' . $this->foto);
 }
 return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama) .
'&background=2563eb&color=fff';
 }
}