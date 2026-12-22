<?php

namespace App\Exceptions;

use DomainException;

/**
 * Dilempar saat sebuah aksi pada pengajuan sesi tidak diizinkan.
 * Pesannya sudah berbahasa Indonesia dan aman ditampilkan ke pengguna.
 */
class SessionRequestException extends DomainException {}
