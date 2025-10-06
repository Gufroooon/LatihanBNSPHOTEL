<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model {
  protected $fillable = ['nama_pemesan','jenis_kelamin','nomor_identitas','room_id','price','tanggal_pesan','durasi','breakfast','total_bayar'];
  protected $casts = ['breakfast'=>'boolean','tanggal_pesan'=>'date'];
  public function room(){ return $this->belongsTo(Room::class); }
}
