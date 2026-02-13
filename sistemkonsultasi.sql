-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Agu 2025 pada 14.53
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistemkonsultasi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwals`
--

CREATE TABLE `jadwals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nip` varchar(255) NOT NULL,
  `nama_pembimbing` varchar(255) NOT NULL,
  `sesi` enum('Pagi','Siang','Sore','Malam') NOT NULL,
  `ruangan` enum('a','b','c','d') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jadwals`
--

INSERT INTO `jadwals` (`id`, `nip`, `nama_pembimbing`, `sesi`, `ruangan`) VALUES
(1, '119002', 'M. Athoilah', 'Pagi', 'a'),
(2, '119001', 'Uswatun Hasanah', 'Siang', 'b'),
(3, '119003', 'Thoriq Amanilah', 'Sore', 'c'),
(4, '119004', 'Siti Zubaidah', 'Malam', 'd'),
(6, '123008', 'M. Athoilah', 'Siang', 'd');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konsultasis`
--

CREATE TABLE `konsultasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `pembimbing_id` bigint(20) UNSIGNED NOT NULL,
  `pesan` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `balasan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `konsultasis`
--

INSERT INTO `konsultasis` (`id`, `user_id`, `pembimbing_id`, `pesan`, `status`, `balasan`, `created_at`, `updated_at`) VALUES
(1, 6, 3, 'p', 'tersampaikan', NULL, '2025-06-15 22:13:24', '2025-06-15 22:13:24');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(9, '2014_10_12_000000_create_users_table', 1),
(10, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(11, '2019_08_19_000000_create_failed_jobs_table', 1),
(12, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(13, '2025_03_13_155341_create_roles_table', 1),
(14, '2025_03_13_230742_create_jadwals_table', 1),
(15, '2025_04_21_004749_create_skrinings_table', 1),
(16, '2025_04_21_042652_create_konsultasis_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `skrinings`
--

CREATE TABLE `skrinings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `jawaban` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`jawaban`)),
  `total_skor` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `skrinings`
--

INSERT INTO `skrinings` (`id`, `user_id`, `jawaban`, `total_skor`, `created_at`, `updated_at`) VALUES
(3, 2, '[\"3\",\"2\",\"3\",\"1\",\"3\",\"4\",\"2\",\"1\",\"3\",\"1\",\"4\",\"2\",\"3\",\"1\",\"4\"]', 37, '2025-06-13 22:14:41', '2025-06-13 22:14:41'),
(4, 2, '[\"1\",\"3\",\"2\",\"4\",\"2\",\"1\",\"4\",\"2\",\"3\",\"2\",\"4\",\"2\",\"3\",\"1\",\"4\"]', 38, '2025-06-15 21:52:44', '2025-06-15 21:52:44'),
(5, 2, '[\"1\",\"3\",\"2\",\"3\",\"4\",\"1\",\"3\",\"2\",\"4\",\"1\",\"3\",\"2\",\"4\",\"3\",\"1\"]', 37, '2025-06-17 20:35:46', '2025-06-17 20:35:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(12) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `email_verified_at`, `password`, `role`, `tgl_lahir`, `alamat`, `no_hp`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@example.com', '2025-06-07 01:34:00', '$2y$10$iWVplF9zaLZ/rTgTfRIaguxRPG0sQWcVmChInhoMEG4/7IeTDBRiW', 'admin', '1990-01-01', 'Jl. Contoh No. 123, Jakarta', '081234567890', 'XM5qn4ovg5M5mGYIKcsYuF8j3bj8rpPGQfJCrLwYt87FRLpRgGdg6odQvLwY', '2025-06-07 01:34:00', '2025-06-07 01:34:00'),
(2, 'user1', 'user1@example.com', '2025-06-07 01:34:00', '$2y$10$LCehKXnRFO7MmLp9WHPwn.layDU3Y4VcgJyQwa2FpEGhyVKsmhOk2', 'santri', '1995-05-15', 'Jl. Contoh No. 456, Bandung', '081298765432', 'gdidDdzIR6JX1SkIemvcgcsnzxhltmk8tZRJTPPIjGQIs60sJ1DO8epnnGuw', '2025-06-07 01:34:00', '2025-06-07 01:34:00'),
(3, 'Athoilah', 'athoilah@gmail.com', '2025-06-07 01:34:00', '$2y$10$r0yEtBBcZ0K94EIJqmDKWOmZI73ILWVX36AQN5UJAgq.S8nncWKKi', 'pembimbing', '1990-01-01', 'Jl. Contoh No. 123, Jakarta', '081234567890', 'i0zxg9hxlu7sLe6WE4WOWRhBufPHGoy0lNuVdRuMmDsQgy7jcqbEPXftrKYS', '2025-06-07 01:34:00', '2025-06-07 01:34:00'),
(4, 'Thoriq', 'thoriq@gmail.com', '2025-06-07 01:34:00', '$2y$10$WLARDPJMqPmT3I8BEbAmkuuhRB5j.4pBRd4z.yx4xuPQXAOK00aA.', 'pembimbing', '1990-01-01', 'Jl. Contoh No. 123, Jakarta', '081234567890', '45g7z2Y4XL', '2025-06-07 01:34:00', '2025-06-07 01:34:00'),
(6, 'Fitran', 'fitran@gmail.com', NULL, '$2y$10$H3MHxnqVqlWTSZPi7Lnvp.toUJ1.qgXInwP4DufAzvqpd5Qvv.MB6', 'santri', '2025-06-16', 'pati', '087945612345', NULL, '2025-06-15 22:12:27', '2025-06-15 22:12:27'),
(7, 'Riyanti', 'ryni@gmail.com', NULL, '$2y$10$8TAgJiq187KPO9nuzyaP0uGmPX37KeVNSDzPlcrLpYfhrj3EAf.dm', 'pembimbing', '1990-01-18', 'Cebolek', '081532546896', NULL, '2025-06-15 22:20:19', '2025-06-15 22:20:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jadwals`
--
ALTER TABLE `jadwals`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `konsultasis`
--
ALTER TABLE `konsultasis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `konsultasis_user_id_foreign` (`user_id`),
  ADD KEY `konsultasis_pembimbing_id_foreign` (`pembimbing_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `skrinings`
--
ALTER TABLE `skrinings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `skrinings_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jadwals`
--
ALTER TABLE `jadwals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `konsultasis`
--
ALTER TABLE `konsultasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `skrinings`
--
ALTER TABLE `skrinings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `konsultasis`
--
ALTER TABLE `konsultasis`
  ADD CONSTRAINT `konsultasis_pembimbing_id_foreign` FOREIGN KEY (`pembimbing_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `konsultasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `skrinings`
--
ALTER TABLE `skrinings`
  ADD CONSTRAINT `skrinings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
