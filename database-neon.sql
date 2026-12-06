--
-- PostgreSQL database dump
--


-- Dumped from database version 16.15 (Ubuntu 16.15-0ubuntu0.24.04.1)
-- Dumped by pg_dump version 16.15 (Ubuntu 16.15-0ubuntu0.24.04.1)




--
-- Name: articles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.articles (
    id bigint NOT NULL,
    author_id bigint,
    title character varying(255) NOT NULL,
    slug character varying(255) NOT NULL,
    category character varying(255) DEFAULT 'Tips'::character varying NOT NULL,
    excerpt character varying(300),
    content text NOT NULL,
    cover_image character varying(255),
    published_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: articles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.articles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: articles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.articles_id_seq OWNED BY public.articles.id;


--
-- Name: bookings; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.bookings (
    id bigint NOT NULL,
    booking_code character varying(20) NOT NULL,
    user_id bigint,
    glamping_unit_id bigint NOT NULL,
    guest_name character varying(255) NOT NULL,
    guest_email character varying(255) NOT NULL,
    guest_phone character varying(20) NOT NULL,
    check_in_date date NOT NULL,
    check_out_date date NOT NULL,
    unit_qty integer DEFAULT 1 NOT NULL,
    room_total bigint DEFAULT '0'::bigint NOT NULL,
    has_insurance boolean DEFAULT false NOT NULL,
    insurance_fee bigint DEFAULT '0'::bigint NOT NULL,
    total_price bigint NOT NULL,
    status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    paid_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT bookings_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'confirmed'::character varying, 'cancelled'::character varying, 'completed'::character varying])::text[])))
);


--
-- Name: bookings_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.bookings_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bookings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.bookings_id_seq OWNED BY public.bookings.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: cancellations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cancellations (
    id bigint NOT NULL,
    booking_id bigint NOT NULL,
    reason text NOT NULL,
    refund_percentage smallint DEFAULT '0'::smallint NOT NULL,
    refund_amount bigint DEFAULT '0'::bigint NOT NULL,
    status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    staff_note text,
    processed_by bigint,
    processed_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT cancellations_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying])::text[])))
);


--
-- Name: cancellations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.cancellations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: cancellations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.cancellations_id_seq OWNED BY public.cancellations.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: glamping_units; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.glamping_units (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    slug character varying(255) NOT NULL,
    category character varying(255) NOT NULL,
    capacity character varying(255) NOT NULL,
    stock_total integer NOT NULL,
    price_per_night bigint NOT NULL,
    facilities json,
    description text,
    image_url character varying(255),
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: glamping_units_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.glamping_units_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: glamping_units_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.glamping_units_id_seq OWNED BY public.glamping_units.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: staff_audit_logs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.staff_audit_logs (
    id bigint NOT NULL,
    user_id bigint,
    action character varying(60) NOT NULL,
    description text NOT NULL,
    created_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: staff_audit_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.staff_audit_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: staff_audit_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.staff_audit_logs_id_seq OWNED BY public.staff_audit_logs.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    phone character varying(20),
    role character varying(255) DEFAULT 'user'::character varying NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT users_role_check CHECK (((role)::text = ANY ((ARRAY['admin'::character varying, 'staff'::character varying, 'user'::character varying])::text[])))
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: articles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles ALTER COLUMN id SET DEFAULT nextval('public.articles_id_seq'::regclass);


--
-- Name: bookings id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bookings ALTER COLUMN id SET DEFAULT nextval('public.bookings_id_seq'::regclass);


--
-- Name: cancellations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cancellations ALTER COLUMN id SET DEFAULT nextval('public.cancellations_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: glamping_units id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.glamping_units ALTER COLUMN id SET DEFAULT nextval('public.glamping_units_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: staff_audit_logs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.staff_audit_logs ALTER COLUMN id SET DEFAULT nextval('public.staff_audit_logs_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Data for Name: articles; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.articles VALUES (1, 2, 'Tips Memilih Tenda Glamping untuk Pemula di Lereng Merapi', 'tips-memilih-tenda-glamping-untuk-pemula-di-lereng-merapi', 'Tips', 'Baru pertama kali glamping? Kenali dulu tipe tenda, kapasitas, dan fasilitas yang sesuai dengan gaya liburanmu di Cangkringan.', 'Glamping (*glamorous camping*) adalah cara paling nyaman menikmati alam tanpa repot mendirikan tenda sendiri. Untuk kamu yang baru pertama kali mencoba di lereng Merapi, berikut beberapa hal yang perlu diperhatikan.

## 1. Sesuaikan dengan jumlah rombongan
- **Berdua dengan pasangan**: pilih *Standard River View Tent* yang intim dengan kasur king.
- **Keluarga kecil atau 3–4 sahabat**: *Deluxe Merapi View* punya tambahan single bed dan balkon pribadi.
- **Rombongan hingga 6 orang**: *Family Glamping Suite* seluas 36 m² dengan ruang keluarga.

## 2. Perhatikan view yang diinginkan
Ingin mendengar gemericik sungai saat tidur? Pilih tenda tepi sungai. Ingin melihat siluet Merapi saat matahari terbit? Tenda dengan balkon menghadap utara adalah jawabannya.

## 3. Cek fasilitas penunjang
Pastikan tersedia AC (udara siang di Cangkringan bisa cukup hangat), sarapan, serta akses ke fasilitas bersama seperti kolam renang, area pemancingan, dan BBQ.

## 4. Pertimbangkan asuransi pembatalan
Cuaca di lereng gunung kadang sulit ditebak. Dengan tambahan Rp 50.000, kamu bisa mendapat refund hingga 100% biaya kamar bila rencana berubah.

Selamat merencanakan liburan pertamamu — *bangun pagi disapa Merapi, malam tidur di tengah sawah!*', NULL, '2026-11-26 02:08:36', '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.articles VALUES (2, 2, 'Checklist Barang Bawaan Glamping Tengah Sawah agar Liburan Anti Ribet', 'checklist-barang-bawaan-glamping-tengah-sawah-agar-liburan-anti-ribet', 'Persiapan', 'Fasilitas sudah lengkap, tapi beberapa barang pribadi tetap wajib dibawa. Ini daftar lengkapnya supaya liburan di tengah sawah makin santai.', 'Walaupun unit glamping kami sudah dilengkapi kasur empuk, AC, dan sarapan, ada beberapa barang yang sebaiknya kamu siapkan sendiri.

## Pakaian
- Jaket atau sweater — suhu malam di lereng Merapi bisa turun cukup dingin.
- Pakaian renang untuk menikmati kolam.
- Sandal yang nyaman untuk berjalan di pematang sawah.

## Perlengkapan pribadi
- Obat-obatan pribadi dan *lotion* anti nyamuk.
- *Sunscreen* dan topi untuk aktivitas siang.
- *Power bank* dan kabel pengisi daya.

## Untuk aktivitas
- Alat pancing pribadi (opsional, tersedia juga di lokasi).
- Bahan makanan tambahan jika ingin BBQ — perlengkapan panggangan sudah tersedia di Family Suite.
- Kamera untuk mengabadikan *sunrise* Merapi.

## Dokumen
- Kartu identitas sesuai nama pemesan.
- **Kode booking** atau Kartu Check-in yang bisa kamu tampilkan dari menu *Cek Booking*.

Ingat, check-in mulai pukul **14:00 WIB** dan check-out paling lambat **12:00 WIB**.', NULL, '2026-11-29 02:08:36', '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.articles VALUES (3, 2, 'Glamping Minimalis: Menikmati Tenangnya Pedesaan Cangkringan', 'glamping-minimalis-menikmati-tenangnya-pedesaan-cangkringan', 'Inspirasi', 'Liburan tidak harus padat jadwal. Coba gaya glamping minimalis: sedikit barang, lebih banyak waktu untuk menikmati suasana desa.', 'Cangkringan, Sleman, adalah desa yang tumbuh di kaki Gunung Merapi. Sawah berundak, udara sejuk, dan ritme hidup yang lambat menjadikannya tempat ideal untuk liburan minimalis.

## Apa itu glamping minimalis?
Konsepnya sederhana: bawa barang secukupnya, kurangi layar gawai, dan perbanyak waktu menikmati momen. Tidak perlu daftar destinasi yang panjang.

## Ide aktivitas sederhana
1. **Jalan pagi menyusuri pematang** sambil menunggu matahari muncul dari balik Merapi.
2. **Memancing santai** di kolam pemancingan tanpa target tangkapan.
3. **Membaca buku di teras** ditemani suara angin dan burung sawah.
4. **Makan malam BBQ** bersama keluarga, lalu memandangi bintang.

## Mendukung warga lokal
Belanjalah oleh-oleh atau makanan dari warung warga sekitar Argomulyo. Liburan minimalis juga berarti meninggalkan jejak sekecil mungkin dan memberi manfaat sebesar mungkin bagi desa.

Sesekali, liburan terbaik adalah yang paling sederhana.', NULL, '2026-12-02 02:08:36', '2026-12-06 02:08:36', '2026-12-06 02:08:36');


--
-- Data for Name: bookings; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.bookings VALUES (1, 'MGTS-DEMO01', 3, 2, 'Rina Wisatawan', 'user@demo.test', '081200000003', '2026-12-16', '2026-12-18', 1, 1300000, true, 50000, 1350000, 'confirmed', '2026-12-14 00:00:00', '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (2, 'MGTS-DEMO02', 3, 1, 'Rina Wisatawan', 'user@demo.test', '081200000003', '2026-12-08', '2026-12-09', 1, 500000, true, 50000, 550000, 'confirmed', '2026-12-06 00:00:00', '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (3, 'MGTS-DEMO03', 3, 3, 'Rina Wisatawan', 'user@demo.test', '081200000003', '2026-11-16', '2026-11-18', 1, 1900000, false, 0, 1900000, 'completed', '2026-11-14 00:00:00', '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (4, 'MGTS-DEMO04', 3, 1, 'Rina Wisatawan', 'user@demo.test', '081200000003', '2026-12-06', '2026-12-07', 1, 500000, false, 0, 500000, 'confirmed', '2026-12-04 00:00:00', '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (5, 'MGTS-DEMO05', 3, 2, 'Rina Wisatawan', 'user@demo.test', '081200000003', '2026-12-27', '2026-12-30', 2, 3900000, false, 0, 3900000, 'pending', NULL, '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (6, 'MGTS-EVQZQ4', NULL, 1, 'Yoga Saputra', 'yoga.saputra@contoh.test', '087953897884', '2026-12-28', '2026-12-31', 2, 3000000, true, 50000, 3050000, 'pending', NULL, '2026-12-06 09:24:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (7, 'MGTS-II0S8P', NULL, 1, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '085684895840', '2026-03-28', '2026-03-29', 2, 1000000, false, 0, 1000000, 'completed', '2026-03-26 00:00:00', '2026-03-21 20:33:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (8, 'MGTS-9SHC1M', NULL, 2, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '085459985097', '2026-08-28', '2026-08-31', 1, 1950000, false, 0, 1950000, 'completed', '2026-08-26 00:00:00', '2026-08-23 15:01:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (9, 'MGTS-4IPHP1', NULL, 3, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '083045952448', '2026-09-30', '2026-10-03', 1, 2850000, true, 50000, 2900000, 'completed', '2026-09-28 00:00:00', '2026-09-16 18:49:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (10, 'MGTS-LKNN8V', NULL, 1, 'Siti Aminah', 'siti.aminah@contoh.test', '083049277239', '2026-10-09', '2026-10-10', 1, 500000, true, 50000, 550000, 'completed', '2026-10-07 00:00:00', '2026-09-16 12:08:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (11, 'MGTS-UP3YBB', NULL, 3, 'Putri Ayu', 'putri.ayu@contoh.test', '082095893388', '2026-07-10', '2026-07-13', 2, 5700000, true, 50000, 5750000, 'completed', '2026-07-08 00:00:00', '2026-07-03 13:48:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (12, 'MGTS-8BYOUM', NULL, 2, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '085959816655', '2026-09-02', '2026-09-04', 1, 1300000, false, 0, 1300000, 'completed', '2026-08-31 00:00:00', '2026-08-23 13:13:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (13, 'MGTS-ILKWCC', NULL, 2, 'Rizky Maulana', 'rizky.maulana@contoh.test', '084760571459', '2026-10-13', '2026-10-15', 2, 2600000, false, 0, 2600000, 'completed', '2026-10-11 00:00:00', '2026-10-02 13:17:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (14, 'MGTS-AQ4H3Y', NULL, 2, 'Maya Sari', 'maya.sari@contoh.test', '086827740437', '2026-09-08', '2026-09-09', 2, 1300000, true, 50000, 1350000, 'completed', '2026-09-06 00:00:00', '2026-08-21 09:13:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (15, 'MGTS-HXXQ6V', NULL, 1, 'Agus Wibowo', 'agus.wibowo@contoh.test', '085947721251', '2026-03-01', '2026-03-02', 2, 1000000, true, 50000, 1050000, 'completed', '2026-02-27 00:00:00', '2026-02-15 13:48:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (16, 'MGTS-G3TY8A', NULL, 1, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '088159386656', '2026-07-30', '2026-07-31', 1, 500000, false, 0, 500000, 'cancelled', '2026-07-28 00:00:00', '2026-07-13 20:00:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (17, 'MGTS-J1VQRG', NULL, 3, 'Siti Aminah', 'siti.aminah@contoh.test', '081994366673', '2026-09-21', '2026-09-23', 2, 3800000, false, 0, 3800000, 'cancelled', '2026-09-19 00:00:00', '2026-09-01 20:03:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (18, 'MGTS-WCISRA', NULL, 2, 'Putri Ayu', 'putri.ayu@contoh.test', '089349066199', '2026-10-13', '2026-10-15', 2, 2600000, true, 50000, 2650000, 'completed', '2026-10-11 00:00:00', '2026-10-09 16:52:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (19, 'MGTS-WKRDT0', NULL, 3, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '081782811590', '2026-05-06', '2026-05-09', 2, 5700000, false, 0, 5700000, 'completed', '2026-05-04 00:00:00', '2026-04-25 16:33:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (20, 'MGTS-ZSSJVD', NULL, 2, 'Andi Pratama', 'andi.pratama@contoh.test', '083540549165', '2026-09-23', '2026-09-24', 2, 1300000, true, 50000, 1350000, 'completed', '2026-09-21 00:00:00', '2026-09-15 19:12:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (21, 'MGTS-T2WB0V', NULL, 2, 'Yoga Saputra', 'yoga.saputra@contoh.test', '082459058806', '2026-12-05', '2026-12-06', 1, 650000, false, 0, 650000, 'completed', '2026-12-03 00:00:00', '2026-11-28 21:28:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (22, 'MGTS-VL5E1E', NULL, 3, 'Agus Wibowo', 'agus.wibowo@contoh.test', '087535369439', '2026-03-26', '2026-03-27', 2, 1900000, false, 0, 1900000, 'completed', '2026-03-24 00:00:00', '2026-03-20 13:35:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (23, 'MGTS-SWBDO5', NULL, 1, 'Siti Aminah', 'siti.aminah@contoh.test', '081475943528', '2026-07-01', '2026-07-03', 1, 1000000, false, 0, 1000000, 'completed', '2026-06-29 00:00:00', '2026-06-22 10:04:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (24, 'MGTS-GELZXX', NULL, 3, 'Dewi Lestari', 'dewi.lestari@contoh.test', '086080078274', '2026-01-22', '2026-01-23', 2, 1900000, true, 50000, 1950000, 'completed', '2026-01-20 00:00:00', '2025-12-31 13:14:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (25, 'MGTS-YD8KQS', NULL, 2, 'Yoga Saputra', 'yoga.saputra@contoh.test', '081958644621', '2026-06-05', '2026-06-07', 2, 2600000, false, 0, 2600000, 'completed', '2026-06-03 00:00:00', '2026-05-22 17:56:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (26, 'MGTS-ANXHDC', NULL, 2, 'Maya Sari', 'maya.sari@contoh.test', '087508169366', '2026-06-30', '2026-07-02', 1, 1300000, true, 50000, 1350000, 'completed', '2026-06-28 00:00:00', '2026-06-06 15:21:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (27, 'MGTS-YGG3TP', NULL, 1, 'Intan Permata', 'intan.permata@contoh.test', '081910125516', '2026-12-01', '2026-12-03', 1, 1000000, false, 0, 1000000, 'completed', '2026-11-29 00:00:00', '2026-11-20 19:48:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (28, 'MGTS-KHTNDW', NULL, 3, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '083357764909', '2026-11-02', '2026-11-04', 1, 1900000, true, 50000, 1950000, 'completed', '2026-10-31 00:00:00', '2026-10-14 18:38:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (29, 'MGTS-TPDSA8', NULL, 1, 'Bayu Aji', 'bayu.aji@contoh.test', '087834632361', '2026-06-16', '2026-06-19', 2, 3000000, true, 50000, 3050000, 'completed', '2026-06-14 00:00:00', '2026-05-26 15:50:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (30, 'MGTS-MCDRDO', NULL, 2, 'Budi Santoso', 'budi.santoso@contoh.test', '083398387655', '2026-03-21', '2026-03-23', 1, 1300000, true, 50000, 1350000, 'completed', '2026-03-19 00:00:00', '2026-03-13 17:12:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (31, 'MGTS-RXMVPC', NULL, 2, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '082690880800', '2026-09-28', '2026-09-30', 2, 2600000, true, 50000, 2650000, 'cancelled', '2026-09-26 00:00:00', '2026-09-09 11:56:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (32, 'MGTS-KVHLNJ', NULL, 1, 'Andi Pratama', 'andi.pratama@contoh.test', '086756516371', '2026-07-18', '2026-07-19', 1, 500000, false, 0, 500000, 'cancelled', '2026-07-16 00:00:00', '2026-07-15 16:40:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (33, 'MGTS-SO50DG', NULL, 2, 'Andi Pratama', 'andi.pratama@contoh.test', '084032880062', '2026-02-24', '2026-02-25', 2, 1300000, false, 0, 1300000, 'completed', '2026-02-22 00:00:00', '2026-02-04 20:38:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (34, 'MGTS-PEGY6P', NULL, 3, 'Agus Wibowo', 'agus.wibowo@contoh.test', '087260760650', '2026-04-02', '2026-04-04', 1, 1900000, true, 50000, 1950000, 'completed', '2026-03-31 00:00:00', '2026-03-27 21:46:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (35, 'MGTS-0S8YGS', NULL, 1, 'Nur Hidayah', 'nur.hidayah@contoh.test', '086940124990', '2026-10-16', '2026-10-19', 1, 1500000, true, 50000, 1550000, 'completed', '2026-10-14 00:00:00', '2026-10-11 20:58:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (36, 'MGTS-TQ7XST', NULL, 2, 'Bayu Aji', 'bayu.aji@contoh.test', '089425339798', '2026-12-12', '2026-12-15', 1, 1950000, true, 50000, 2000000, 'confirmed', '2026-12-10 00:00:00', '2026-11-25 15:00:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (37, 'MGTS-U2N2Y3', NULL, 2, 'Bayu Aji', 'bayu.aji@contoh.test', '082992097347', '2026-10-31', '2026-11-03', 2, 3900000, false, 0, 3900000, 'completed', '2026-10-29 00:00:00', '2026-10-14 12:46:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (38, 'MGTS-NF9RVS', NULL, 1, 'Putri Ayu', 'putri.ayu@contoh.test', '088829996346', '2026-05-07', '2026-05-10', 2, 3000000, false, 0, 3000000, 'completed', '2026-05-05 00:00:00', '2026-04-18 18:04:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (39, 'MGTS-BYPJRO', NULL, 3, 'Budi Santoso', 'budi.santoso@contoh.test', '087278435029', '2026-12-29', '2027-01-01', 2, 5700000, false, 0, 5700000, 'confirmed', '2026-12-27 00:00:00', '2026-12-22 15:24:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (40, 'MGTS-IR8XZS', NULL, 2, 'Budi Santoso', 'budi.santoso@contoh.test', '082084075180', '2026-03-20', '2026-03-22', 2, 2600000, false, 0, 2600000, 'completed', '2026-03-18 00:00:00', '2026-03-05 12:02:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (41, 'MGTS-KTII3W', NULL, 3, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '084822878797', '2026-11-04', '2026-11-05', 1, 950000, true, 50000, 1000000, 'completed', '2026-11-02 00:00:00', '2026-10-16 13:51:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (42, 'MGTS-5ZNSLT', NULL, 2, 'Putri Ayu', 'putri.ayu@contoh.test', '085875328618', '2026-04-06', '2026-04-07', 2, 1300000, false, 0, 1300000, 'completed', '2026-04-04 00:00:00', '2026-03-24 21:52:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (43, 'MGTS-8N3BLI', NULL, 1, 'Maya Sari', 'maya.sari@contoh.test', '089346115858', '2026-08-17', '2026-08-20', 1, 1500000, true, 50000, 1550000, 'completed', '2026-08-15 00:00:00', '2026-08-14 10:54:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (44, 'MGTS-WIXYHO', NULL, 1, 'Bayu Aji', 'bayu.aji@contoh.test', '085554843181', '2026-07-23', '2026-07-26', 1, 1500000, false, 0, 1500000, 'cancelled', '2026-07-21 00:00:00', '2026-06-30 13:34:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (45, 'MGTS-FMGSIE', NULL, 1, 'Yoga Saputra', 'yoga.saputra@contoh.test', '085447686918', '2026-05-02', '2026-05-05', 2, 3000000, false, 0, 3000000, 'completed', '2026-04-30 00:00:00', '2026-04-11 14:44:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (46, 'MGTS-QDM0PE', NULL, 3, 'Putri Ayu', 'putri.ayu@contoh.test', '089724647540', '2026-11-24', '2026-11-27', 1, 2850000, false, 0, 2850000, 'completed', '2026-11-22 00:00:00', '2026-11-09 08:07:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (47, 'MGTS-FWAO8E', NULL, 2, 'Bayu Aji', 'bayu.aji@contoh.test', '087755980292', '2026-04-01', '2026-04-02', 1, 650000, false, 0, 650000, 'completed', '2026-03-30 00:00:00', '2026-03-28 21:45:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (48, 'MGTS-FB457G', NULL, 3, 'Putri Ayu', 'putri.ayu@contoh.test', '088704613093', '2026-08-11', '2026-08-14', 1, 2850000, true, 50000, 2900000, 'completed', '2026-08-09 00:00:00', '2026-07-24 21:03:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (49, 'MGTS-XY7LQS', NULL, 3, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '083174327935', '2026-03-14', '2026-03-17', 2, 5700000, true, 50000, 5750000, 'completed', '2026-03-12 00:00:00', '2026-03-07 21:35:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (50, 'MGTS-U3YIMK', NULL, 1, 'Andi Pratama', 'andi.pratama@contoh.test', '084188698221', '2026-11-18', '2026-11-19', 1, 500000, false, 0, 500000, 'cancelled', '2026-11-16 00:00:00', '2026-11-13 13:38:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (51, 'MGTS-GRFE1W', NULL, 2, 'Intan Permata', 'intan.permata@contoh.test', '085511533704', '2026-09-11', '2026-09-13', 2, 2600000, true, 50000, 2650000, 'completed', '2026-09-09 00:00:00', '2026-09-08 12:28:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (52, 'MGTS-CFHFOE', NULL, 2, 'Yoga Saputra', 'yoga.saputra@contoh.test', '086799952807', '2026-05-24', '2026-05-25', 2, 1300000, false, 0, 1300000, 'completed', '2026-05-22 00:00:00', '2026-05-20 13:19:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (53, 'MGTS-WN15YU', NULL, 1, 'Andi Pratama', 'andi.pratama@contoh.test', '087131308660', '2026-06-14', '2026-06-15', 1, 500000, false, 0, 500000, 'completed', '2026-06-12 00:00:00', '2026-06-04 20:14:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (54, 'MGTS-MMVLUH', NULL, 2, 'Yoga Saputra', 'yoga.saputra@contoh.test', '086527085091', '2026-12-08', '2026-12-09', 1, 650000, true, 50000, 700000, 'confirmed', '2026-12-06 00:00:00', '2026-11-20 13:23:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (55, 'MGTS-PU9E6L', NULL, 3, 'Putri Ayu', 'putri.ayu@contoh.test', '089629931982', '2026-11-23', '2026-11-24', 2, 1900000, false, 0, 1900000, 'completed', '2026-11-21 00:00:00', '2026-11-04 14:12:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (56, 'MGTS-E0WPDD', NULL, 3, 'Putri Ayu', 'putri.ayu@contoh.test', '082439891672', '2026-08-25', '2026-08-26', 1, 950000, true, 50000, 1000000, 'completed', '2026-08-23 00:00:00', '2026-07-31 13:41:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (57, 'MGTS-2U2DAK', NULL, 2, 'Intan Permata', 'intan.permata@contoh.test', '085888226938', '2026-09-08', '2026-09-09', 1, 650000, true, 50000, 700000, 'completed', '2026-09-06 00:00:00', '2026-08-23 10:15:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (58, 'MGTS-M76IJH', NULL, 3, 'Maya Sari', 'maya.sari@contoh.test', '082889569095', '2026-09-18', '2026-09-19', 2, 1900000, true, 50000, 1950000, 'completed', '2026-09-16 00:00:00', '2026-08-24 16:33:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (59, 'MGTS-PKIYTY', NULL, 2, 'Nur Hidayah', 'nur.hidayah@contoh.test', '083086494571', '2026-07-15', '2026-07-18', 1, 1950000, false, 0, 1950000, 'cancelled', '2026-07-13 00:00:00', '2026-07-04 12:06:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (60, 'MGTS-ZBOXJG', NULL, 2, 'Rizky Maulana', 'rizky.maulana@contoh.test', '082088755824', '2026-03-05', '2026-03-06', 2, 1300000, true, 50000, 1350000, 'completed', '2026-03-03 00:00:00', '2026-02-26 16:14:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (61, 'MGTS-1ZB0PZ', NULL, 2, 'Dewi Lestari', 'dewi.lestari@contoh.test', '087570654073', '2026-11-21', '2026-11-24', 2, 3900000, true, 50000, 3950000, 'cancelled', '2026-11-19 00:00:00', '2026-10-29 13:20:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (62, 'MGTS-772NHS', NULL, 2, 'Dewi Lestari', 'dewi.lestari@contoh.test', '087213783940', '2026-11-20', '2026-11-21', 2, 1300000, true, 50000, 1350000, 'completed', '2026-11-18 00:00:00', '2026-11-05 08:28:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (63, 'MGTS-M3C0CD', NULL, 2, 'Siti Aminah', 'siti.aminah@contoh.test', '085180488677', '2026-10-23', '2026-10-25', 2, 2600000, false, 0, 2600000, 'completed', '2026-10-21 00:00:00', '2026-10-05 11:34:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (64, 'MGTS-SYQPSN', NULL, 3, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '084111981266', '2027-01-03', '2027-01-04', 2, 1900000, false, 0, 1900000, 'confirmed', '2027-01-01 00:00:00', '2026-12-10 15:29:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (65, 'MGTS-JUWZPT', NULL, 3, 'Yoga Saputra', 'yoga.saputra@contoh.test', '089987868658', '2026-11-23', '2026-11-26', 1, 2850000, false, 0, 2850000, 'completed', '2026-11-21 00:00:00', '2026-11-01 09:05:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (66, 'MGTS-RYRBMU', NULL, 3, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '083606124496', '2026-10-15', '2026-10-18', 1, 2850000, false, 0, 2850000, 'cancelled', '2026-10-13 00:00:00', '2026-10-08 21:56:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (67, 'MGTS-ZTHP2B', NULL, 1, 'Yoga Saputra', 'yoga.saputra@contoh.test', '081785856210', '2026-07-05', '2026-07-06', 1, 500000, true, 50000, 550000, 'completed', '2026-07-03 00:00:00', '2026-06-19 18:26:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (68, 'MGTS-FUOG4Q', NULL, 3, 'Larasati', 'larasati@contoh.test', '089915807922', '2026-05-18', '2026-05-20', 1, 1900000, false, 0, 1900000, 'completed', '2026-05-16 00:00:00', '2026-05-14 19:51:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (69, 'MGTS-KVPARN', NULL, 2, 'Nur Hidayah', 'nur.hidayah@contoh.test', '085775402108', '2026-07-05', '2026-07-08', 1, 1950000, false, 0, 1950000, 'completed', '2026-07-03 00:00:00', '2026-07-01 13:10:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (70, 'MGTS-1QGDSP', NULL, 3, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '085729705186', '2026-04-15', '2026-04-18', 1, 2850000, false, 0, 2850000, 'completed', '2026-04-13 00:00:00', '2026-04-06 10:31:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (71, 'MGTS-GBKBWR', NULL, 2, 'Larasati', 'larasati@contoh.test', '087186594008', '2026-07-22', '2026-07-23', 2, 1300000, true, 50000, 1350000, 'completed', '2026-07-20 00:00:00', '2026-06-29 15:40:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (72, 'MGTS-DVXRMY', NULL, 3, 'Budi Santoso', 'budi.santoso@contoh.test', '088100020575', '2026-02-26', '2026-02-28', 2, 3800000, false, 0, 3800000, 'completed', '2026-02-24 00:00:00', '2026-02-04 08:34:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (73, 'MGTS-NHVGDW', NULL, 3, 'Yoga Saputra', 'yoga.saputra@contoh.test', '088349852478', '2026-02-17', '2026-02-19', 1, 1900000, true, 50000, 1950000, 'completed', '2026-02-15 00:00:00', '2026-01-28 16:47:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (74, 'MGTS-OG7AX9', NULL, 2, 'Yoga Saputra', 'yoga.saputra@contoh.test', '086067217403', '2026-07-26', '2026-07-28', 2, 2600000, true, 50000, 2650000, 'cancelled', '2026-07-24 00:00:00', '2026-07-22 10:01:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (75, 'MGTS-SSFWTT', NULL, 1, 'Bayu Aji', 'bayu.aji@contoh.test', '086090704669', '2026-08-22', '2026-08-25', 2, 3000000, true, 50000, 3050000, 'completed', '2026-08-20 00:00:00', '2026-08-18 12:39:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (76, 'MGTS-UCVEMG', NULL, 3, 'Nur Hidayah', 'nur.hidayah@contoh.test', '089238699747', '2026-03-31', '2026-04-02', 2, 3800000, true, 50000, 3850000, 'completed', '2026-03-29 00:00:00', '2026-03-16 09:23:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (77, 'MGTS-YJFFPW', NULL, 2, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '088795529338', '2026-12-16', '2026-12-17', 1, 650000, false, 0, 650000, 'confirmed', '2026-12-14 00:00:00', '2026-11-24 12:42:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (78, 'MGTS-KVYCJH', NULL, 3, 'Siti Aminah', 'siti.aminah@contoh.test', '085925788842', '2026-02-28', '2026-03-01', 1, 950000, true, 50000, 1000000, 'cancelled', '2026-02-26 00:00:00', '2026-02-07 12:02:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (79, 'MGTS-EKAOQM', NULL, 1, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '084176623201', '2026-05-14', '2026-05-15', 2, 1000000, false, 0, 1000000, 'completed', '2026-05-12 00:00:00', '2026-04-21 11:23:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (80, 'MGTS-DOWDDE', NULL, 3, 'Siti Aminah', 'siti.aminah@contoh.test', '087854742571', '2026-09-23', '2026-09-24', 1, 950000, true, 50000, 1000000, 'completed', '2026-09-21 00:00:00', '2026-09-14 15:26:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (81, 'MGTS-UEDNYG', NULL, 3, 'Rizky Maulana', 'rizky.maulana@contoh.test', '084045635433', '2026-10-07', '2026-10-09', 1, 1900000, true, 50000, 1950000, 'completed', '2026-10-05 00:00:00', '2026-09-20 11:47:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (82, 'MGTS-8LMIEU', NULL, 2, 'Yoga Saputra', 'yoga.saputra@contoh.test', '082725994017', '2026-12-27', '2026-12-30', 2, 3900000, true, 50000, 3950000, 'confirmed', '2026-12-25 00:00:00', '2026-12-22 09:53:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (83, 'MGTS-ZZB60M', NULL, 1, 'Nur Hidayah', 'nur.hidayah@contoh.test', '087885353125', '2026-05-27', '2026-05-30', 2, 3000000, false, 0, 3000000, 'completed', '2026-05-25 00:00:00', '2026-05-05 19:12:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (84, 'MGTS-6GCUSD', NULL, 1, 'Andi Pratama', 'andi.pratama@contoh.test', '089824432130', '2026-07-12', '2026-07-13', 2, 1000000, false, 0, 1000000, 'completed', '2026-07-10 00:00:00', '2026-06-19 08:08:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (85, 'MGTS-UCTGFJ', NULL, 2, 'Putri Ayu', 'putri.ayu@contoh.test', '084784389932', '2026-09-25', '2026-09-27', 2, 2600000, true, 50000, 2650000, 'cancelled', '2026-09-23 00:00:00', '2026-09-16 17:21:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (86, 'MGTS-DYV4IY', NULL, 1, 'Bayu Aji', 'bayu.aji@contoh.test', '084525059082', '2026-07-25', '2026-07-28', 1, 1500000, true, 50000, 1550000, 'completed', '2026-07-23 00:00:00', '2026-07-02 12:11:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (87, 'MGTS-UNZNKM', NULL, 1, 'Siti Aminah', 'siti.aminah@contoh.test', '082596625436', '2026-05-04', '2026-05-06', 1, 1000000, false, 0, 1000000, 'cancelled', '2026-05-02 00:00:00', '2026-04-10 16:53:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (88, 'MGTS-0MB67F', NULL, 2, 'Larasati', 'larasati@contoh.test', '087137206897', '2026-04-22', '2026-04-24', 2, 2600000, false, 0, 2600000, 'completed', '2026-04-20 00:00:00', '2026-03-29 11:21:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (89, 'MGTS-M2I2XW', NULL, 3, 'Maya Sari', 'maya.sari@contoh.test', '089438204277', '2026-10-09', '2026-10-10', 1, 950000, true, 50000, 1000000, 'completed', '2026-10-07 00:00:00', '2026-09-30 19:49:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (90, 'MGTS-XKQQU7', NULL, 2, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '087066204700', '2026-01-29', '2026-02-01', 1, 1950000, false, 0, 1950000, 'cancelled', '2026-01-27 00:00:00', '2026-01-05 18:10:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (91, 'MGTS-KGRDHC', NULL, 3, 'Larasati', 'larasati@contoh.test', '086667161875', '2026-09-04', '2026-09-05', 2, 1900000, false, 0, 1900000, 'completed', '2026-09-02 00:00:00', '2026-08-15 15:04:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (92, 'MGTS-OMNBBP', NULL, 3, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '085206028223', '2026-12-03', '2026-12-04', 2, 1900000, true, 50000, 1950000, 'completed', '2026-12-01 00:00:00', '2026-11-22 09:22:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (93, 'MGTS-FZJUUL', NULL, 3, 'Rizky Maulana', 'rizky.maulana@contoh.test', '084778423262', '2026-07-29', '2026-07-31', 2, 3800000, false, 0, 3800000, 'completed', '2026-07-27 00:00:00', '2026-07-04 16:42:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (94, 'MGTS-JSMHKC', NULL, 3, 'Dewi Lestari', 'dewi.lestari@contoh.test', '083365134664', '2026-10-02', '2026-10-04', 1, 1900000, true, 50000, 1950000, 'completed', '2026-09-30 00:00:00', '2026-09-11 21:55:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (95, 'MGTS-DBAIZA', NULL, 1, 'Yoga Saputra', 'yoga.saputra@contoh.test', '089828898557', '2026-11-03', '2026-11-05', 1, 1000000, false, 0, 1000000, 'completed', '2026-11-01 00:00:00', '2026-10-22 13:03:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (96, 'MGTS-NEMOKM', NULL, 3, 'Putri Ayu', 'putri.ayu@contoh.test', '081533704923', '2026-05-20', '2026-05-21', 1, 950000, true, 50000, 1000000, 'completed', '2026-05-18 00:00:00', '2026-05-08 13:08:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (97, 'MGTS-GC338F', NULL, 3, 'Agus Wibowo', 'agus.wibowo@contoh.test', '085316583853', '2026-05-19', '2026-05-21', 1, 1900000, false, 0, 1900000, 'completed', '2026-05-17 00:00:00', '2026-05-09 08:07:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (98, 'MGTS-5MC0YA', NULL, 1, 'Siti Aminah', 'siti.aminah@contoh.test', '084809951676', '2026-10-12', '2026-10-13', 1, 500000, true, 50000, 550000, 'completed', '2026-10-10 00:00:00', '2026-09-18 16:48:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (99, 'MGTS-J2WPSD', NULL, 1, 'Yoga Saputra', 'yoga.saputra@contoh.test', '084173100886', '2026-09-19', '2026-09-21', 1, 1000000, true, 50000, 1050000, 'completed', '2026-09-17 00:00:00', '2026-09-08 16:34:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (100, 'MGTS-ZGJBEM', NULL, 2, 'Dewi Lestari', 'dewi.lestari@contoh.test', '082867376855', '2026-12-05', '2026-12-07', 1, 1300000, true, 50000, 1350000, 'cancelled', '2026-12-03 00:00:00', '2026-12-02 10:35:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (101, 'MGTS-WPABGI', NULL, 1, 'Budi Santoso', 'budi.santoso@contoh.test', '083359378182', '2026-11-22', '2026-11-24', 2, 2000000, true, 50000, 2050000, 'completed', '2026-11-20 00:00:00', '2026-11-14 16:41:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (102, 'MGTS-T64J5S', NULL, 3, 'Maya Sari', 'maya.sari@contoh.test', '089025560702', '2026-05-12', '2026-05-13', 2, 1900000, true, 50000, 1950000, 'completed', '2026-05-10 00:00:00', '2026-04-24 20:05:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (103, 'MGTS-XREUAU', NULL, 3, 'Putri Ayu', 'putri.ayu@contoh.test', '081183501223', '2026-04-26', '2026-04-28', 1, 1900000, true, 50000, 1950000, 'completed', '2026-04-24 00:00:00', '2026-04-20 08:23:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (104, 'MGTS-ZTIQH8', NULL, 1, 'Rizky Maulana', 'rizky.maulana@contoh.test', '089322549639', '2026-11-02', '2026-11-05', 2, 3000000, false, 0, 3000000, 'cancelled', '2026-10-31 00:00:00', '2026-10-24 11:46:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (105, 'MGTS-LIYFR5', NULL, 2, 'Maya Sari', 'maya.sari@contoh.test', '081166732423', '2026-05-15', '2026-05-18', 2, 3900000, true, 50000, 3950000, 'completed', '2026-05-13 00:00:00', '2026-04-30 14:34:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (106, 'MGTS-AVI2GQ', NULL, 2, 'Budi Santoso', 'budi.santoso@contoh.test', '086793823466', '2026-10-10', '2026-10-13', 2, 3900000, true, 50000, 3950000, 'completed', '2026-10-08 00:00:00', '2026-10-03 17:39:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (107, 'MGTS-VM65FV', NULL, 3, 'Putri Ayu', 'putri.ayu@contoh.test', '083981838162', '2026-05-04', '2026-05-06', 2, 3800000, false, 0, 3800000, 'completed', '2026-05-02 00:00:00', '2026-04-30 12:12:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (108, 'MGTS-LCEBWN', NULL, 2, 'Maya Sari', 'maya.sari@contoh.test', '084386453697', '2026-12-30', '2027-01-01', 2, 2600000, true, 50000, 2650000, 'confirmed', '2026-12-28 00:00:00', '2026-12-08 16:30:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (109, 'MGTS-AL7NPD', NULL, 3, 'Maya Sari', 'maya.sari@contoh.test', '084587547403', '2026-11-04', '2026-11-05', 2, 1900000, false, 0, 1900000, 'completed', '2026-11-02 00:00:00', '2026-10-18 18:56:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (110, 'MGTS-OPTA8N', NULL, 2, 'Siti Aminah', 'siti.aminah@contoh.test', '084581753820', '2026-01-26', '2026-01-29', 1, 1950000, true, 50000, 2000000, 'completed', '2026-01-24 00:00:00', '2026-01-08 08:50:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (111, 'MGTS-ND3DNV', NULL, 3, 'Yoga Saputra', 'yoga.saputra@contoh.test', '083371510683', '2026-09-07', '2026-09-08', 2, 1900000, false, 0, 1900000, 'cancelled', '2026-09-05 00:00:00', '2026-08-25 21:40:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (112, 'MGTS-XKK0P7', NULL, 2, 'Dewi Lestari', 'dewi.lestari@contoh.test', '081039440000', '2026-10-16', '2026-10-19', 2, 3900000, false, 0, 3900000, 'completed', '2026-10-14 00:00:00', '2026-09-30 20:50:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (113, 'MGTS-TMFKH4', NULL, 2, 'Yoga Saputra', 'yoga.saputra@contoh.test', '085030559926', '2026-10-05', '2026-10-08', 2, 3900000, false, 0, 3900000, 'completed', '2026-10-03 00:00:00', '2026-09-19 16:21:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (114, 'MGTS-ADX2ZF', NULL, 1, 'Rizky Maulana', 'rizky.maulana@contoh.test', '083791305203', '2026-11-06', '2026-11-08', 2, 2000000, true, 50000, 2050000, 'completed', '2026-11-04 00:00:00', '2026-10-13 09:58:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (115, 'MGTS-GWHMNO', NULL, 1, 'Dewi Lestari', 'dewi.lestari@contoh.test', '085853803186', '2026-06-10', '2026-06-12', 1, 1000000, false, 0, 1000000, 'completed', '2026-06-08 00:00:00', '2026-05-27 18:44:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (116, 'MGTS-4Y0MEE', NULL, 1, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '087986855758', '2026-07-18', '2026-07-19', 1, 500000, true, 50000, 550000, 'completed', '2026-07-16 00:00:00', '2026-07-10 13:25:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (117, 'MGTS-NWZQA3', NULL, 1, 'Putri Ayu', 'putri.ayu@contoh.test', '085415450025', '2026-12-16', '2026-12-19', 2, 3000000, true, 50000, 3050000, 'confirmed', '2026-12-14 00:00:00', '2026-11-24 17:07:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (118, 'MGTS-B5LLOF', NULL, 2, 'Nur Hidayah', 'nur.hidayah@contoh.test', '084291975521', '2026-06-03', '2026-06-04', 2, 1300000, true, 50000, 1350000, 'completed', '2026-06-01 00:00:00', '2026-05-13 18:33:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (119, 'MGTS-JGA7GQ', NULL, 1, 'Maya Sari', 'maya.sari@contoh.test', '082769686634', '2026-03-05', '2026-03-06', 2, 1000000, true, 50000, 1050000, 'completed', '2026-03-03 00:00:00', '2026-02-28 18:46:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (120, 'MGTS-GGOAT8', NULL, 3, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '085797410124', '2026-12-17', '2026-12-20', 1, 2850000, false, 0, 2850000, 'confirmed', '2026-12-15 00:00:00', '2026-12-13 14:50:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (121, 'MGTS-4I0GQF', NULL, 3, 'Rizky Maulana', 'rizky.maulana@contoh.test', '087195767294', '2026-12-10', '2026-12-12', 2, 3800000, false, 0, 3800000, 'confirmed', '2026-12-08 00:00:00', '2026-12-01 17:17:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (122, 'MGTS-8BALYI', NULL, 2, 'Bayu Aji', 'bayu.aji@contoh.test', '088128061184', '2026-05-31', '2026-06-03', 1, 1950000, true, 50000, 2000000, 'completed', '2026-05-29 00:00:00', '2026-05-19 21:30:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (123, 'MGTS-H7Q6DK', NULL, 3, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '086085827625', '2026-10-21', '2026-10-23', 2, 3800000, false, 0, 3800000, 'cancelled', '2026-10-19 00:00:00', '2026-10-16 08:39:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (124, 'MGTS-ZEQZLK', NULL, 1, 'Dewi Lestari', 'dewi.lestari@contoh.test', '088223495306', '2026-11-25', '2026-11-26', 1, 500000, true, 50000, 550000, 'completed', '2026-11-23 00:00:00', '2026-11-02 19:41:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (125, 'MGTS-EZPOUF', NULL, 3, 'Rizky Maulana', 'rizky.maulana@contoh.test', '085621027960', '2026-05-22', '2026-05-25', 2, 5700000, false, 0, 5700000, 'completed', '2026-05-20 00:00:00', '2026-04-30 16:14:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (126, 'MGTS-ITY1SM', NULL, 2, 'Bayu Aji', 'bayu.aji@contoh.test', '082022017649', '2026-10-27', '2026-10-28', 1, 650000, false, 0, 650000, 'cancelled', '2026-10-25 00:00:00', '2026-10-24 15:26:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (127, 'MGTS-YQ5968', NULL, 3, 'Larasati', 'larasati@contoh.test', '084516034970', '2026-06-05', '2026-06-08', 1, 2850000, true, 50000, 2900000, 'completed', '2026-06-03 00:00:00', '2026-05-14 15:53:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (128, 'MGTS-ZAHIJB', NULL, 2, 'Putri Ayu', 'putri.ayu@contoh.test', '087685961549', '2026-09-23', '2026-09-25', 1, 1300000, false, 0, 1300000, 'completed', '2026-09-21 00:00:00', '2026-09-17 16:56:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (129, 'MGTS-9IPH4O', NULL, 1, 'Rizky Maulana', 'rizky.maulana@contoh.test', '089515371421', '2026-10-15', '2026-10-16', 2, 1000000, true, 50000, 1050000, 'completed', '2026-10-13 00:00:00', '2026-10-03 12:39:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (130, 'MGTS-U699YK', NULL, 2, 'Budi Santoso', 'budi.santoso@contoh.test', '082386791170', '2026-10-16', '2026-10-17', 2, 1300000, false, 0, 1300000, 'completed', '2026-10-14 00:00:00', '2026-09-23 16:53:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (131, 'MGTS-XYFJWU', NULL, 2, 'Putri Ayu', 'putri.ayu@contoh.test', '086726970431', '2026-04-12', '2026-04-15', 2, 3900000, false, 0, 3900000, 'completed', '2026-04-10 00:00:00', '2026-03-28 17:34:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (132, 'MGTS-X68GBF', NULL, 2, 'Agus Wibowo', 'agus.wibowo@contoh.test', '087248233952', '2026-10-10', '2026-10-13', 2, 3900000, true, 50000, 3950000, 'completed', '2026-10-08 00:00:00', '2026-09-28 17:15:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (133, 'MGTS-MKMCV6', NULL, 2, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '089067372741', '2026-12-05', '2026-12-06', 2, 1300000, false, 0, 1300000, 'completed', '2026-12-03 00:00:00', '2026-11-18 08:13:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (134, 'MGTS-O0UOR6', NULL, 2, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '081184283680', '2027-01-05', '2027-01-08', 1, 1950000, true, 50000, 2000000, 'pending', NULL, '2026-12-18 10:43:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (135, 'MGTS-AJLFKD', NULL, 1, 'Agus Wibowo', 'agus.wibowo@contoh.test', '085518995722', '2026-08-28', '2026-08-30', 2, 2000000, false, 0, 2000000, 'completed', '2026-08-26 00:00:00', '2026-08-13 19:33:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (136, 'MGTS-H2UPNP', NULL, 1, 'Siti Aminah', 'siti.aminah@contoh.test', '088338915583', '2026-05-23', '2026-05-25', 2, 2000000, true, 50000, 2050000, 'completed', '2026-05-21 00:00:00', '2026-05-10 12:04:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (137, 'MGTS-OFJPPM', NULL, 2, 'Andi Pratama', 'andi.pratama@contoh.test', '086515465974', '2026-12-12', '2026-12-13', 1, 650000, false, 0, 650000, 'confirmed', '2026-12-10 00:00:00', '2026-12-07 10:35:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (138, 'MGTS-ZKBRVW', NULL, 3, 'Budi Santoso', 'budi.santoso@contoh.test', '085007404820', '2026-09-17', '2026-09-18', 2, 1900000, true, 50000, 1950000, 'cancelled', '2026-09-15 00:00:00', '2026-09-11 18:37:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (139, 'MGTS-KVA5C7', NULL, 2, 'Dewi Lestari', 'dewi.lestari@contoh.test', '088993021923', '2026-11-05', '2026-11-08', 1, 1950000, false, 0, 1950000, 'completed', '2026-11-03 00:00:00', '2026-10-31 18:37:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (140, 'MGTS-QLXEVD', NULL, 2, 'Agus Wibowo', 'agus.wibowo@contoh.test', '086315490718', '2026-10-17', '2026-10-19', 1, 1300000, false, 0, 1300000, 'cancelled', '2026-10-15 00:00:00', '2026-10-01 08:17:00', '2026-12-06 02:08:36');
INSERT INTO public.bookings VALUES (141, 'MGTS-FVVVUG', NULL, 3, 'Budi Santoso', 'budi.santoso@contoh.test', '087798900819', '2026-09-28', '2026-09-29', 1, 950000, true, 50000, 1000000, 'completed', '2026-09-26 00:00:00', '2026-09-06 11:04:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (142, 'MGTS-2GEH4F', NULL, 1, 'Nur Hidayah', 'nur.hidayah@contoh.test', '084135221547', '2026-07-14', '2026-07-15', 2, 1000000, true, 50000, 1050000, 'completed', '2026-07-12 00:00:00', '2026-07-11 13:12:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (143, 'MGTS-21FM30', NULL, 1, 'Nur Hidayah', 'nur.hidayah@contoh.test', '088998167394', '2026-11-14', '2026-11-16', 1, 1000000, false, 0, 1000000, 'completed', '2026-11-12 00:00:00', '2026-10-24 17:38:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (144, 'MGTS-ACCVLS', NULL, 2, 'Agus Wibowo', 'agus.wibowo@contoh.test', '084084844594', '2026-03-01', '2026-03-03', 2, 2600000, false, 0, 2600000, 'completed', '2026-02-27 00:00:00', '2026-02-20 09:19:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (145, 'MGTS-UBT64O', NULL, 1, 'Maya Sari', 'maya.sari@contoh.test', '086198115044', '2026-08-16', '2026-08-17', 2, 1000000, true, 50000, 1050000, 'completed', '2026-08-14 00:00:00', '2026-08-03 12:27:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (146, 'MGTS-PFGMV8', NULL, 1, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '083744004436', '2026-11-28', '2026-11-30', 2, 2000000, true, 50000, 2050000, 'completed', '2026-11-26 00:00:00', '2026-11-10 13:33:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (147, 'MGTS-UR7HNM', NULL, 1, 'Siti Aminah', 'siti.aminah@contoh.test', '084625480207', '2026-04-15', '2026-04-17', 2, 2000000, false, 0, 2000000, 'completed', '2026-04-13 00:00:00', '2026-03-22 21:22:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (148, 'MGTS-BI3S0W', NULL, 2, 'Larasati', 'larasati@contoh.test', '089871773820', '2026-06-04', '2026-06-06', 1, 1300000, true, 50000, 1350000, 'completed', '2026-06-02 00:00:00', '2026-05-25 13:58:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (149, 'MGTS-YKAFOC', NULL, 1, 'Rizky Maulana', 'rizky.maulana@contoh.test', '084698968070', '2026-12-16', '2026-12-17', 2, 1000000, false, 0, 1000000, 'confirmed', '2026-12-14 00:00:00', '2026-11-24 21:30:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (150, 'MGTS-VSOEQ1', NULL, 2, 'Maya Sari', 'maya.sari@contoh.test', '084425583629', '2026-01-11', '2026-01-14', 2, 3900000, true, 50000, 3950000, 'cancelled', '2026-01-09 00:00:00', '2026-01-03 12:38:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (151, 'MGTS-WYEUH5', NULL, 1, 'Agus Wibowo', 'agus.wibowo@contoh.test', '089090876910', '2026-02-04', '2026-02-05', 1, 500000, true, 50000, 550000, 'completed', '2026-02-02 00:00:00', '2026-01-17 11:42:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (152, 'MGTS-71H4WL', NULL, 2, 'Agus Wibowo', 'agus.wibowo@contoh.test', '081120631520', '2026-10-04', '2026-10-06', 2, 2600000, true, 50000, 2650000, 'completed', '2026-10-02 00:00:00', '2026-09-09 15:00:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (153, 'MGTS-2LIKZ7', NULL, 2, 'Bayu Aji', 'bayu.aji@contoh.test', '082960152585', '2026-06-29', '2026-07-01', 1, 1300000, false, 0, 1300000, 'completed', '2026-06-27 00:00:00', '2026-06-13 12:02:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (154, 'MGTS-NJ5KN9', NULL, 1, 'Maya Sari', 'maya.sari@contoh.test', '084703810359', '2026-06-03', '2026-06-04', 2, 1000000, false, 0, 1000000, 'completed', '2026-06-01 00:00:00', '2026-05-21 11:43:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (155, 'MGTS-MBAMEH', NULL, 3, 'Nur Hidayah', 'nur.hidayah@contoh.test', '081745030045', '2026-04-06', '2026-04-09', 1, 2850000, false, 0, 2850000, 'completed', '2026-04-04 00:00:00', '2026-03-22 09:30:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (156, 'MGTS-UGQ7AI', NULL, 3, 'Yoga Saputra', 'yoga.saputra@contoh.test', '084170619938', '2026-12-17', '2026-12-20', 1, 2850000, true, 50000, 2900000, 'confirmed', '2026-12-15 00:00:00', '2026-12-02 14:03:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (157, 'MGTS-QRVPYK', NULL, 1, 'Andi Pratama', 'andi.pratama@contoh.test', '085729476045', '2026-04-01', '2026-04-03', 2, 2000000, false, 0, 2000000, 'completed', '2026-03-30 00:00:00', '2026-03-18 20:41:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (158, 'MGTS-PWBDDW', NULL, 3, 'Budi Santoso', 'budi.santoso@contoh.test', '088905240669', '2026-08-07', '2026-08-09', 1, 1900000, true, 50000, 1950000, 'completed', '2026-08-05 00:00:00', '2026-07-15 16:05:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (159, 'MGTS-UVGVZJ', NULL, 2, 'Nur Hidayah', 'nur.hidayah@contoh.test', '082411496541', '2026-06-09', '2026-06-12', 2, 3900000, true, 50000, 3950000, 'completed', '2026-06-07 00:00:00', '2026-06-03 12:14:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (160, 'MGTS-NCIMT9', NULL, 2, 'Siti Aminah', 'siti.aminah@contoh.test', '086605689358', '2026-12-26', '2026-12-28', 1, 1300000, false, 0, 1300000, 'confirmed', '2026-12-24 00:00:00', '2026-12-10 18:10:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (161, 'MGTS-MZ1E0R', NULL, 1, 'Siti Aminah', 'siti.aminah@contoh.test', '083106684027', '2026-03-11', '2026-03-14', 1, 1500000, true, 50000, 1550000, 'completed', '2026-03-09 00:00:00', '2026-02-14 17:24:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (162, 'MGTS-CFMZER', NULL, 1, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '089212822720', '2026-12-29', '2026-12-31', 1, 1000000, true, 50000, 1050000, 'confirmed', '2026-12-27 00:00:00', '2026-12-21 18:45:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (163, 'MGTS-AQ21JE', NULL, 3, 'Andi Pratama', 'andi.pratama@contoh.test', '088223775277', '2026-01-10', '2026-01-12', 2, 3800000, true, 50000, 3850000, 'completed', '2026-01-08 00:00:00', '2025-12-17 12:50:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (164, 'MGTS-LTTQMC', NULL, 1, 'Yoga Saputra', 'yoga.saputra@contoh.test', '084563363109', '2026-11-15', '2026-11-18', 2, 3000000, true, 50000, 3050000, 'completed', '2026-11-13 00:00:00', '2026-11-03 16:46:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (165, 'MGTS-W2WNGM', NULL, 2, 'Dewi Lestari', 'dewi.lestari@contoh.test', '086031572888', '2026-01-19', '2026-01-21', 2, 2600000, false, 0, 2600000, 'completed', '2026-01-17 00:00:00', '2026-01-10 16:06:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (166, 'MGTS-UIJRRM', NULL, 2, 'Nur Hidayah', 'nur.hidayah@contoh.test', '086419671343', '2026-04-24', '2026-04-27', 2, 3900000, true, 50000, 3950000, 'completed', '2026-04-22 00:00:00', '2026-04-19 18:55:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (167, 'MGTS-JCZUDN', NULL, 1, 'Bayu Aji', 'bayu.aji@contoh.test', '087482054125', '2026-06-15', '2026-06-16', 1, 500000, true, 50000, 550000, 'completed', '2026-06-13 00:00:00', '2026-05-21 12:48:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (168, 'MGTS-T1LXNC', NULL, 1, 'Intan Permata', 'intan.permata@contoh.test', '084586930737', '2027-01-04', '2027-01-06', 1, 1000000, false, 0, 1000000, 'confirmed', '2027-01-02 00:00:00', '2026-12-16 15:12:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (169, 'MGTS-FSMQ1O', NULL, 2, 'Intan Permata', 'intan.permata@contoh.test', '088462548539', '2026-07-01', '2026-07-04', 1, 1950000, false, 0, 1950000, 'completed', '2026-06-29 00:00:00', '2026-06-09 20:23:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (170, 'MGTS-YRE096', NULL, 3, 'Larasati', 'larasati@contoh.test', '081321077806', '2026-07-16', '2026-07-18', 1, 1900000, true, 50000, 1950000, 'cancelled', '2026-07-14 00:00:00', '2026-06-26 11:23:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (171, 'MGTS-RXCVYW', NULL, 3, 'Putri Ayu', 'putri.ayu@contoh.test', '086137574294', '2026-12-05', '2026-12-06', 2, 1900000, true, 50000, 1950000, 'cancelled', '2026-12-03 00:00:00', '2026-11-18 14:38:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (172, 'MGTS-ZACPWK', NULL, 3, 'Rizky Maulana', 'rizky.maulana@contoh.test', '084744569181', '2026-07-10', '2026-07-13', 2, 5700000, true, 50000, 5750000, 'completed', '2026-07-08 00:00:00', '2026-06-17 09:22:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (173, 'MGTS-ZEL6BZ', NULL, 3, 'Larasati', 'larasati@contoh.test', '084463566358', '2026-07-08', '2026-07-09', 2, 1900000, true, 50000, 1950000, 'cancelled', '2026-07-06 00:00:00', '2026-06-19 11:07:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (174, 'MGTS-T7BJSS', NULL, 3, 'Andi Pratama', 'andi.pratama@contoh.test', '082460268403', '2026-05-19', '2026-05-21', 1, 1900000, true, 50000, 1950000, 'completed', '2026-05-17 00:00:00', '2026-04-25 13:07:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (175, 'MGTS-BICIF5', NULL, 2, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '082851962763', '2026-06-24', '2026-06-26', 2, 2600000, false, 0, 2600000, 'completed', '2026-06-22 00:00:00', '2026-06-18 11:44:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (176, 'MGTS-QYYDAX', NULL, 1, 'Maya Sari', 'maya.sari@contoh.test', '086518791175', '2026-09-20', '2026-09-22', 1, 1000000, false, 0, 1000000, 'cancelled', '2026-09-18 00:00:00', '2026-09-10 10:18:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (177, 'MGTS-XYNGHX', NULL, 3, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '086393318098', '2026-02-17', '2026-02-18', 1, 950000, false, 0, 950000, 'completed', '2026-02-15 00:00:00', '2026-01-25 21:29:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (178, 'MGTS-6T28R0', NULL, 2, 'Agus Wibowo', 'agus.wibowo@contoh.test', '081359325250', '2026-10-18', '2026-10-21', 2, 3900000, true, 50000, 3950000, 'cancelled', '2026-10-16 00:00:00', '2026-10-08 13:18:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (179, 'MGTS-FCRGQC', NULL, 2, 'Intan Permata', 'intan.permata@contoh.test', '086070284829', '2026-12-01', '2026-12-03', 1, 1300000, true, 50000, 1350000, 'completed', '2026-11-29 00:00:00', '2026-11-15 17:24:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (180, 'MGTS-GR08UE', NULL, 3, 'Nur Hidayah', 'nur.hidayah@contoh.test', '085134413825', '2026-09-28', '2026-10-01', 2, 5700000, false, 0, 5700000, 'completed', '2026-09-26 00:00:00', '2026-09-18 15:00:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (181, 'MGTS-6K9OWH', NULL, 1, 'Maya Sari', 'maya.sari@contoh.test', '086678601347', '2026-02-03', '2026-02-06', 1, 1500000, true, 50000, 1550000, 'completed', '2026-02-01 00:00:00', '2026-01-22 09:41:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (182, 'MGTS-C4EIQK', NULL, 1, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '083715223271', '2026-05-27', '2026-05-29', 1, 1000000, false, 0, 1000000, 'cancelled', '2026-05-25 00:00:00', '2026-05-06 14:22:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (183, 'MGTS-UYZWES', NULL, 1, 'Maya Sari', 'maya.sari@contoh.test', '088949241085', '2026-08-15', '2026-08-18', 2, 3000000, true, 50000, 3050000, 'completed', '2026-08-13 00:00:00', '2026-08-03 13:17:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (184, 'MGTS-QFHVUD', NULL, 2, 'Larasati', 'larasati@contoh.test', '081936515981', '2026-12-31', '2027-01-03', 2, 3900000, false, 0, 3900000, 'confirmed', '2026-12-29 00:00:00', '2026-12-09 19:39:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (185, 'MGTS-SG3IBV', NULL, 1, 'Dewi Lestari', 'dewi.lestari@contoh.test', '088150137784', '2026-09-20', '2026-09-21', 1, 500000, false, 0, 500000, 'cancelled', '2026-09-18 00:00:00', '2026-09-11 17:35:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (186, 'MGTS-YBFHKG', NULL, 1, 'Bayu Aji', 'bayu.aji@contoh.test', '082540147643', '2026-10-22', '2026-10-25', 2, 3000000, true, 50000, 3050000, 'completed', '2026-10-20 00:00:00', '2026-09-30 10:19:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (187, 'MGTS-YOWKQO', NULL, 3, 'Budi Santoso', 'budi.santoso@contoh.test', '088649037642', '2026-05-09', '2026-05-10', 1, 950000, false, 0, 950000, 'completed', '2026-05-07 00:00:00', '2026-04-26 16:52:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (188, 'MGTS-U1NH7U', NULL, 1, 'Bayu Aji', 'bayu.aji@contoh.test', '086150807278', '2026-06-29', '2026-06-30', 2, 1000000, true, 50000, 1050000, 'completed', '2026-06-27 00:00:00', '2026-06-26 16:05:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (189, 'MGTS-XUEUWB', NULL, 3, 'Rizky Maulana', 'rizky.maulana@contoh.test', '082231414299', '2026-12-22', '2026-12-25', 1, 2850000, true, 50000, 2900000, 'confirmed', '2026-12-20 00:00:00', '2026-12-04 21:09:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (190, 'MGTS-PN7NWS', NULL, 3, 'Nur Hidayah', 'nur.hidayah@contoh.test', '081471455942', '2026-07-24', '2026-07-26', 2, 3800000, true, 50000, 3850000, 'completed', '2026-07-22 00:00:00', '2026-07-12 13:13:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (191, 'MGTS-J5L5AG', NULL, 3, 'Andi Pratama', 'andi.pratama@contoh.test', '086269105465', '2026-02-02', '2026-02-04', 1, 1900000, false, 0, 1900000, 'completed', '2026-01-31 00:00:00', '2026-01-30 17:26:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (192, 'MGTS-BZNWEJ', NULL, 3, 'Yoga Saputra', 'yoga.saputra@contoh.test', '081326529231', '2026-10-03', '2026-10-05', 2, 3800000, false, 0, 3800000, 'completed', '2026-10-01 00:00:00', '2026-09-11 11:01:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (193, 'MGTS-YGRXLZ', NULL, 2, 'Siti Aminah', 'siti.aminah@contoh.test', '085230608577', '2026-06-18', '2026-06-20', 1, 1300000, false, 0, 1300000, 'completed', '2026-06-16 00:00:00', '2026-05-26 19:18:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (194, 'MGTS-263UGR', NULL, 2, 'Yoga Saputra', 'yoga.saputra@contoh.test', '088900265051', '2026-09-10', '2026-09-11', 2, 1300000, true, 50000, 1350000, 'cancelled', '2026-09-08 00:00:00', '2026-08-22 12:24:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (195, 'MGTS-VXZL7Q', NULL, 2, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '085327167974', '2026-03-15', '2026-03-16', 2, 1300000, false, 0, 1300000, 'completed', '2026-03-13 00:00:00', '2026-02-28 11:16:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (196, 'MGTS-A72MTR', NULL, 2, 'Agus Wibowo', 'agus.wibowo@contoh.test', '089667989379', '2026-07-01', '2026-07-03', 1, 1300000, true, 50000, 1350000, 'completed', '2026-06-29 00:00:00', '2026-06-14 18:30:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (197, 'MGTS-DLRLP7', NULL, 2, 'Agus Wibowo', 'agus.wibowo@contoh.test', '088941585797', '2026-01-30', '2026-02-02', 1, 1950000, false, 0, 1950000, 'completed', '2026-01-28 00:00:00', '2026-01-20 19:54:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (198, 'MGTS-JH7LB6', NULL, 2, 'Maya Sari', 'maya.sari@contoh.test', '085670321399', '2026-02-23', '2026-02-25', 2, 2600000, true, 50000, 2650000, 'completed', '2026-02-21 00:00:00', '2026-02-20 20:39:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (199, 'MGTS-RUTW5U', NULL, 2, 'Nur Hidayah', 'nur.hidayah@contoh.test', '081187795697', '2026-10-15', '2026-10-18', 1, 1950000, true, 50000, 2000000, 'completed', '2026-10-13 00:00:00', '2026-10-02 12:14:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (200, 'MGTS-YVM3RP', NULL, 2, 'Maya Sari', 'maya.sari@contoh.test', '083086721656', '2026-10-27', '2026-10-30', 1, 1950000, false, 0, 1950000, 'completed', '2026-10-25 00:00:00', '2026-10-21 12:20:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (201, 'MGTS-PZHTD4', NULL, 3, 'Fajar Nugroho', 'fajar.nugroho@contoh.test', '084016030985', '2026-09-22', '2026-09-25', 1, 2850000, false, 0, 2850000, 'completed', '2026-09-20 00:00:00', '2026-09-05 19:06:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (202, 'MGTS-DOQRS6', NULL, 3, 'Agus Wibowo', 'agus.wibowo@contoh.test', '085460669443', '2026-11-26', '2026-11-28', 1, 1900000, true, 50000, 1950000, 'completed', '2026-11-24 00:00:00', '2026-11-09 14:14:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (203, 'MGTS-JG7ZYW', NULL, 3, 'Intan Permata', 'intan.permata@contoh.test', '086475992849', '2026-08-26', '2026-08-28', 2, 3800000, false, 0, 3800000, 'completed', '2026-08-24 00:00:00', '2026-08-08 14:07:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (204, 'MGTS-WD1EVG', NULL, 1, 'Agus Wibowo', 'agus.wibowo@contoh.test', '086396999783', '2026-09-28', '2026-09-29', 2, 1000000, true, 50000, 1050000, 'completed', '2026-09-26 00:00:00', '2026-09-18 20:33:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (205, 'MGTS-WWYPSP', NULL, 3, 'Agus Wibowo', 'agus.wibowo@contoh.test', '085607588759', '2026-11-13', '2026-11-16', 1, 2850000, false, 0, 2850000, 'completed', '2026-11-11 00:00:00', '2026-11-10 10:58:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (206, 'MGTS-OOB5DD', NULL, 2, 'Bayu Aji', 'bayu.aji@contoh.test', '084364352345', '2026-09-06', '2026-09-09', 2, 3900000, true, 50000, 3950000, 'completed', '2026-09-04 00:00:00', '2026-08-30 10:53:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (207, 'MGTS-AUGB00', NULL, 1, 'Larasati', 'larasati@contoh.test', '083244581574', '2027-01-05', '2027-01-07', 2, 2000000, true, 50000, 2050000, 'confirmed', '2027-01-03 00:00:00', '2026-12-23 16:15:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (208, 'MGTS-MGLNPA', NULL, 1, 'Putri Ayu', 'putri.ayu@contoh.test', '083749063419', '2026-11-24', '2026-11-27', 2, 3000000, true, 50000, 3050000, 'completed', '2026-11-22 00:00:00', '2026-11-15 10:40:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (209, 'MGTS-MVZN5U', NULL, 2, 'Dewi Lestari', 'dewi.lestari@contoh.test', '084449935626', '2026-12-25', '2026-12-28', 1, 1950000, false, 0, 1950000, 'confirmed', '2026-12-23 00:00:00', '2026-12-04 12:50:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (210, 'MGTS-EDGIFU', NULL, 3, 'Siti Aminah', 'siti.aminah@contoh.test', '083313925003', '2026-09-26', '2026-09-28', 2, 3800000, false, 0, 3800000, 'cancelled', '2026-09-24 00:00:00', '2026-09-14 17:56:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (211, 'MGTS-55QWUC', NULL, 3, 'Yoga Saputra', 'yoga.saputra@contoh.test', '088837616502', '2026-04-04', '2026-04-06', 2, 3800000, false, 0, 3800000, 'completed', '2026-04-02 00:00:00', '2026-03-23 20:08:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (212, 'MGTS-BNVSXE', NULL, 3, 'Maya Sari', 'maya.sari@contoh.test', '083956832249', '2026-01-16', '2026-01-18', 2, 3800000, true, 50000, 3850000, 'cancelled', '2026-01-14 00:00:00', '2025-12-29 20:27:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (213, 'MGTS-PVRAMO', NULL, 3, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '084787929719', '2026-10-15', '2026-10-18', 1, 2850000, true, 50000, 2900000, 'completed', '2026-10-13 00:00:00', '2026-10-03 10:55:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (214, 'MGTS-PGDC8S', NULL, 1, 'Bayu Aji', 'bayu.aji@contoh.test', '084050616308', '2026-06-18', '2026-06-20', 1, 1000000, false, 0, 1000000, 'completed', '2026-06-16 00:00:00', '2026-05-24 12:31:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (215, 'MGTS-K9GQ2T', NULL, 1, 'Maya Sari', 'maya.sari@contoh.test', '088567317785', '2026-07-11', '2026-07-13', 1, 1000000, false, 0, 1000000, 'completed', '2026-07-09 00:00:00', '2026-06-21 16:02:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (216, 'MGTS-V4QGMN', NULL, 3, 'Bayu Aji', 'bayu.aji@contoh.test', '083777790393', '2026-11-19', '2026-11-20', 2, 1900000, true, 50000, 1950000, 'completed', '2026-11-17 00:00:00', '2026-10-28 20:40:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (217, 'MGTS-5FEKVO', NULL, 1, 'Rizky Maulana', 'rizky.maulana@contoh.test', '086726275221', '2026-11-06', '2026-11-08', 1, 1000000, true, 50000, 1050000, 'cancelled', '2026-11-04 00:00:00', '2026-11-02 13:49:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (218, 'MGTS-EVKB05', NULL, 3, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '086202258816', '2026-12-22', '2026-12-25', 2, 5700000, false, 0, 5700000, 'confirmed', '2026-12-20 00:00:00', '2026-11-29 19:09:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (219, 'MGTS-L7GXGU', NULL, 2, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '082597388675', '2026-08-21', '2026-08-24', 2, 3900000, true, 50000, 3950000, 'cancelled', '2026-08-19 00:00:00', '2026-08-05 14:57:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (220, 'MGTS-US1BAK', NULL, 1, 'Bayu Aji', 'bayu.aji@contoh.test', '081579890273', '2026-10-20', '2026-10-23', 1, 1500000, false, 0, 1500000, 'completed', '2026-10-18 00:00:00', '2026-10-10 20:05:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (221, 'MGTS-KTFSNL', NULL, 3, 'Budi Santoso', 'budi.santoso@contoh.test', '086507780938', '2026-11-27', '2026-11-29', 2, 3800000, true, 50000, 3850000, 'completed', '2026-11-25 00:00:00', '2026-11-12 12:29:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (222, 'MGTS-SPG0CM', NULL, 2, 'Nur Hidayah', 'nur.hidayah@contoh.test', '082715074667', '2026-04-21', '2026-04-22', 2, 1300000, false, 0, 1300000, 'completed', '2026-04-19 00:00:00', '2026-04-17 15:44:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (223, 'MGTS-Y9PIPJ', NULL, 3, 'Siti Aminah', 'siti.aminah@contoh.test', '082954898838', '2026-11-29', '2026-12-02', 2, 5700000, true, 50000, 5750000, 'completed', '2026-11-27 00:00:00', '2026-11-26 10:36:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (224, 'MGTS-XLKHKH', NULL, 3, 'Larasati', 'larasati@contoh.test', '084674668395', '2026-11-21', '2026-11-22', 1, 950000, true, 50000, 1000000, 'cancelled', '2026-11-19 00:00:00', '2026-11-18 20:40:00', '2026-12-06 02:08:37');
INSERT INTO public.bookings VALUES (225, 'MGTS-4HIAXI', NULL, 2, 'Hendra Gunawan', 'hendra.gunawan@contoh.test', '088315085346', '2026-09-07', '2026-09-08', 1, 650000, true, 50000, 700000, 'completed', '2026-09-05 00:00:00', '2026-08-15 12:20:00', '2026-12-06 02:08:37');


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: cancellations; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.cancellations VALUES (1, 2, 'Ada acara keluarga mendadak sehingga tidak bisa berangkat.', 50, 250000, 'pending', NULL, NULL, NULL, '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (2, 16, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-07-14 20:00:00', '2026-07-14 01:00:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (3, 17, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-09-02 20:03:00', '2026-09-02 01:03:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (4, 20, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-09-16 19:12:00', '2026-09-15 22:12:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (5, 31, 'Perubahan jadwal perjalanan.', 100, 2600000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-09-10 11:56:00', '2026-09-09 16:56:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (6, 32, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-07-16 16:40:00', '2026-07-15 21:40:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (7, 44, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-07-01 13:34:00', '2026-06-30 18:34:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (8, 46, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-11-10 08:07:00', '2026-11-09 11:07:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (9, 50, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-11-14 13:38:00', '2026-11-13 18:38:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (10, 51, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-09-09 12:28:00', '2026-09-08 15:28:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (11, 59, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-07-05 12:06:00', '2026-07-04 17:06:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (12, 61, 'Perubahan jadwal perjalanan.', 100, 3900000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-10-30 13:20:00', '2026-10-29 18:20:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (13, 66, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-10-09 21:56:00', '2026-10-09 02:56:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (14, 74, 'Perubahan jadwal perjalanan.', 100, 2600000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-07-23 10:01:00', '2026-07-22 15:01:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (15, 78, 'Perubahan jadwal perjalanan.', 100, 950000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-02-08 12:02:00', '2026-02-07 17:02:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (16, 85, 'Perubahan jadwal perjalanan.', 100, 2600000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-09-17 17:21:00', '2026-09-16 22:21:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (17, 87, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-04-11 16:53:00', '2026-04-10 21:53:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (18, 90, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-01-06 18:10:00', '2026-01-05 23:10:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (19, 91, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-08-16 15:04:00', '2026-08-15 18:04:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (20, 100, 'Perubahan jadwal perjalanan.', 100, 1300000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-12-03 10:35:00', '2026-12-02 15:35:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (21, 102, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-04-25 20:05:00', '2026-04-24 23:05:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (22, 104, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-10-25 11:46:00', '2026-10-24 16:46:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (23, 107, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-05-01 12:12:00', '2026-04-30 15:12:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (24, 111, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-08-26 21:40:00', '2026-08-26 02:40:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (25, 116, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-07-11 13:25:00', '2026-07-10 16:25:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (26, 123, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-10-17 08:39:00', '2026-10-16 13:39:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (27, 126, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-10-25 15:26:00', '2026-10-24 20:26:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (28, 130, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-09-24 16:53:00', '2026-09-23 19:53:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (29, 138, 'Perubahan jadwal perjalanan.', 100, 1900000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-09-12 18:37:00', '2026-09-11 23:37:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (30, 140, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-10-02 08:17:00', '2026-10-01 13:17:00', '2026-12-06 02:08:36');
INSERT INTO public.cancellations VALUES (31, 150, 'Perubahan jadwal perjalanan.', 100, 3900000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-01-04 12:38:00', '2026-01-03 17:38:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (32, 159, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-06-04 12:14:00', '2026-06-03 15:14:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (33, 161, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-02-15 17:24:00', '2026-02-14 20:24:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (34, 169, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-06-10 20:23:00', '2026-06-09 23:23:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (35, 170, 'Perubahan jadwal perjalanan.', 100, 1900000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-06-27 11:23:00', '2026-06-26 16:23:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (36, 171, 'Perubahan jadwal perjalanan.', 100, 1900000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-11-19 14:38:00', '2026-11-18 19:38:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (37, 173, 'Perubahan jadwal perjalanan.', 100, 1900000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-06-20 11:07:00', '2026-06-19 16:07:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (38, 176, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-09-11 10:18:00', '2026-09-10 15:18:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (39, 178, 'Perubahan jadwal perjalanan.', 100, 3900000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-10-09 13:18:00', '2026-10-08 18:18:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (40, 182, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-05-07 14:22:00', '2026-05-06 19:22:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (41, 185, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-09-12 17:35:00', '2026-09-11 22:35:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (42, 191, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-01-31 17:26:00', '2026-01-30 20:26:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (43, 194, 'Perubahan jadwal perjalanan.', 100, 1300000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-08-23 12:24:00', '2026-08-22 17:24:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (44, 203, 'Ingin membatalkan karena cuaca.', 0, 0, 'rejected', 'Pengajuan melewati batas waktu, tamu tetap menginap.', 2, '2026-08-09 14:07:00', '2026-08-08 17:07:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (45, 210, 'Perubahan jadwal perjalanan.', 0, 0, 'approved', 'Tanpa asuransi, deposit hangus.', 2, '2026-09-15 17:56:00', '2026-09-14 22:56:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (46, 212, 'Perubahan jadwal perjalanan.', 100, 3800000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2025-12-30 20:27:00', '2025-12-30 01:27:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (47, 217, 'Perubahan jadwal perjalanan.', 100, 1000000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-11-03 13:49:00', '2026-11-02 18:49:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (48, 219, 'Perubahan jadwal perjalanan.', 100, 3900000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-08-06 14:57:00', '2026-08-05 19:57:00', '2026-12-06 02:08:37');
INSERT INTO public.cancellations VALUES (49, 224, 'Perubahan jadwal perjalanan.', 100, 950000, 'approved', 'Refund ditransfer ke rekening tamu.', 2, '2026-11-19 20:40:00', '2026-11-19 01:40:00', '2026-12-06 02:08:37');


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: glamping_units; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.glamping_units VALUES (1, 'Standard River View Tent', 'standard-river-view-tent', 'Couple/Standard', '2 Dewasa', 8, 500000, '["King Bed","AC","Smart TV","WiFi","View Sungai & Sawah","Sarapan 2 Orang"]', 'Tenda glamping romantis untuk berdua, menghadap aliran sungai dan hamparan sawah hijau. Cocok untuk pasangan yang ingin rehat dari hiruk-pikuk kota.', NULL, true, '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.glamping_units VALUES (2, 'Deluxe Merapi View (Balkon)', 'deluxe-merapi-view-balkon', 'Deluxe', '3-4 Dewasa', 6, 650000, '["1 King + 1 Single Bed","Balkon View Gunung Merapi","AC","Smart TV","Pembuat Kopi\/Teh","Sarapan"]', 'Bangun pagi langsung disapa Gunung Merapi dari balkon pribadi. Ruang lebih lega untuk keluarga kecil atau sahabat.', NULL, true, '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.glamping_units VALUES (3, 'Family Glamping Suite', 'family-glamping-suite', 'Family/Rombongan', 'hingga 6 Dewasa', 4, 950000, '["Luas 36m\u00b2","Ruang Keluarga","Teras Sawah","Akses Kolam Renang & Pemancingan","Perlengkapan BBQ","Sarapan"]', 'Suite terluas untuk keluarga besar atau rombongan, lengkap dengan teras sawah, perlengkapan BBQ, serta akses kolam renang dan pemancingan.', NULL, true, '2026-12-06 02:08:36', '2026-12-06 02:08:36');


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.migrations VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO public.migrations VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO public.migrations VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO public.migrations VALUES (4, '2026_01_01_000001_create_glamping_units_table', 1);
INSERT INTO public.migrations VALUES (5, '2026_01_01_000002_create_articles_table', 1);
INSERT INTO public.migrations VALUES (6, '2026_01_01_000003_create_bookings_table', 1);
INSERT INTO public.migrations VALUES (7, '2026_01_01_000004_create_cancellations_table', 1);
INSERT INTO public.migrations VALUES (8, '2026_01_01_000005_create_staff_audit_logs_table', 1);


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: staff_audit_logs; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.staff_audit_logs VALUES (1, 2, 'unit.update', 'Mengubah tarif "Deluxe Merapi View (Balkon)" dari Rp 600.000 menjadi Rp 650.000.', '2026-11-22 02:08:37');
INSERT INTO public.staff_audit_logs VALUES (2, 2, 'article.create', 'Menambahkan artikel "Glamping Minimalis: Menikmati Tenangnya Pedesaan Cangkringan".', '2026-12-02 02:08:37');
INSERT INTO public.staff_audit_logs VALUES (3, 2, 'cancellation.approve', 'Menyetujui pembatalan booking contoh, refund 100%.', '2026-12-04 02:08:37');


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.users VALUES (1, 'Admin Merapi', 'admin@demo.test', '081200000001', 'admin', '2026-12-06 02:08:36', '$2y$12$Ron0nhwKiwHdNZboQrRYI.FeqabBBGX6gScOA7Tmqp2DMZPfObXBO', NULL, '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.users VALUES (2, 'Staff Resepsionis', 'staff@demo.test', '081200000002', 'staff', '2026-12-06 02:08:36', '$2y$12$5ZhMDOgWjyNapUyFBY25zujspD8sb7qgsR2HR8eJHs9S5InQd7YJG', NULL, '2026-12-06 02:08:36', '2026-12-06 02:08:36');
INSERT INTO public.users VALUES (3, 'Rina Wisatawan', 'user@demo.test', '081200000003', 'user', '2026-12-06 02:08:36', '$2y$12$DRlMsTwXhfuquereUpZ/UuURuwZLc8G8rPPYb64gXDt9GJrDZjSZK', NULL, '2026-12-06 02:08:36', '2026-12-06 02:08:36');


--
-- Name: articles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.articles_id_seq', 3, true);


--
-- Name: bookings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.bookings_id_seq', 225, true);


--
-- Name: cancellations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.cancellations_id_seq', 49, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: glamping_units_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.glamping_units_id_seq', 3, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 8, true);


--
-- Name: staff_audit_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.staff_audit_logs_id_seq', 3, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 3, true);


--
-- Name: articles articles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles
    ADD CONSTRAINT articles_pkey PRIMARY KEY (id);


--
-- Name: articles articles_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles
    ADD CONSTRAINT articles_slug_unique UNIQUE (slug);


--
-- Name: bookings bookings_booking_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bookings
    ADD CONSTRAINT bookings_booking_code_unique UNIQUE (booking_code);


--
-- Name: bookings bookings_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bookings
    ADD CONSTRAINT bookings_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: cancellations cancellations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cancellations
    ADD CONSTRAINT cancellations_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: glamping_units glamping_units_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.glamping_units
    ADD CONSTRAINT glamping_units_pkey PRIMARY KEY (id);


--
-- Name: glamping_units glamping_units_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.glamping_units
    ADD CONSTRAINT glamping_units_slug_unique UNIQUE (slug);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: staff_audit_logs staff_audit_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.staff_audit_logs
    ADD CONSTRAINT staff_audit_logs_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: bookings_glamping_unit_id_check_in_date_check_out_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX bookings_glamping_unit_id_check_in_date_check_out_date_index ON public.bookings USING btree (glamping_unit_id, check_in_date, check_out_date);


--
-- Name: bookings_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX bookings_status_index ON public.bookings USING btree (status);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: cancellations_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cancellations_status_index ON public.cancellations USING btree (status);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: staff_audit_logs_action_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX staff_audit_logs_action_index ON public.staff_audit_logs USING btree (action);


--
-- Name: users_role_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX users_role_index ON public.users USING btree (role);


--
-- Name: articles articles_author_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.articles
    ADD CONSTRAINT articles_author_id_foreign FOREIGN KEY (author_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: bookings bookings_glamping_unit_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bookings
    ADD CONSTRAINT bookings_glamping_unit_id_foreign FOREIGN KEY (glamping_unit_id) REFERENCES public.glamping_units(id) ON DELETE RESTRICT;


--
-- Name: bookings bookings_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bookings
    ADD CONSTRAINT bookings_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: cancellations cancellations_booking_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cancellations
    ADD CONSTRAINT cancellations_booking_id_foreign FOREIGN KEY (booking_id) REFERENCES public.bookings(id) ON DELETE CASCADE;


--
-- Name: cancellations cancellations_processed_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cancellations
    ADD CONSTRAINT cancellations_processed_by_foreign FOREIGN KEY (processed_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: staff_audit_logs staff_audit_logs_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.staff_audit_logs
    ADD CONSTRAINT staff_audit_logs_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- PostgreSQL database dump complete
--


