--
-- PostgreSQL database dump
--

\restrict SHaTFMOjtO6FANrLwVa02V2mfgvt8Kv6DGO24W1QadkXUOlgVULkn192tKZfFrm

-- Dumped from database version 17.6
-- Dumped by pg_dump version 17.6

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: data_form; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.data_form (
    id_form_data integer NOT NULL,
    id_form bigint,
    id_registrasi bigint,
    data json,
    is_delete boolean DEFAULT false,
    create_by bigint,
    update_by bigint,
    create_time_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP,
    update_time_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.data_form OWNER TO postgres;

--
-- Name: COLUMN data_form.id_form_data; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.data_form.id_form_data IS 'Primary Key';


--
-- Name: data_form_id_form_data_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.data_form_id_form_data_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.data_form_id_form_data_seq OWNER TO postgres;

--
-- Name: data_form_id_form_data_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.data_form_id_form_data_seq OWNED BY public.data_form.id_form_data;


--
-- Name: migration; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migration (
    version character varying(180) NOT NULL,
    apply_time integer
);


ALTER TABLE public.migration OWNER TO postgres;

--
-- Name: registrasi; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.registrasi (
    id_registrasi integer NOT NULL,
    no_registrasi bigint,
    no_rekam_medis bigint,
    nama_pasien character varying(255),
    tanggal_lahir date,
    nik bigint,
    create_by bigint,
    create_time_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP,
    update_by bigint,
    update_time_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE public.registrasi OWNER TO postgres;

--
-- Name: COLUMN registrasi.id_registrasi; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.registrasi.id_registrasi IS 'Primary Key';


--
-- Name: registrasi_id_registrasi_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.registrasi_id_registrasi_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.registrasi_id_registrasi_seq OWNER TO postgres;

--
-- Name: registrasi_id_registrasi_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.registrasi_id_registrasi_seq OWNED BY public.registrasi.id_registrasi;


--
-- Name: data_form id_form_data; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_form ALTER COLUMN id_form_data SET DEFAULT nextval('public.data_form_id_form_data_seq'::regclass);


--
-- Name: registrasi id_registrasi; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.registrasi ALTER COLUMN id_registrasi SET DEFAULT nextval('public.registrasi_id_registrasi_seq'::regclass);


--
-- Data for Name: data_form; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.data_form (id_form_data, id_form, id_registrasi, data, is_delete, create_by, update_by, create_time_at, update_time_at) FROM stdin;
2	\N	2	"{\\"tanggal_pengkajian\\":\\"2025-08-21\\",\\"jam_pengkajian\\":\\"21:15\\",\\"klinik\\":\\"dasda\\",\\"cara_masuk\\":[\\"jalan_tanpa_dibantu\\"],\\"anamnesis\\":[\\"autoanamnesis\\"],\\"diperoleh\\":\\"-\\",\\"hubungan\\":\\"-\\",\\"alergi\\":\\"telor\\",\\"keluhan\\":\\"sakit pinggang\\",\\"cek_fisik\\":{\\"keadaan_umum\\":[\\"tidak_tampak_sakit\\"],\\"warna_kulit\\":[\\"normal\\"]},\\"kesadaran\\":\\"compos_mentis\\",\\"tanda_vital\\":{\\"td\\":\\"1\\",\\"td_value\\":\\"138\\\\/92\\",\\"p\\":\\"1\\",\\"p_value\\":\\"123\\",\\"n\\":\\"1\\",\\"n_value\\":\\"12\\",\\"s\\":\\"1\\",\\"s_value\\":\\"32\\"},\\"fungsional\\":{\\"alat_bantu_value\\":\\"-\\",\\"protesa_value\\":\\"-\\",\\"cacat_tubuh_value\\":\\"-\\",\\"adl\\":\\"mandiri\\",\\"riwayat_jatuh\\":\\"-\\"},\\"antrapometri\\":{\\"bb\\":\\"1\\",\\"bb_value\\":\\"90\\",\\"tb\\":\\"1\\",\\"tb_value\\":\\"122\\",\\"pb\\":\\"1\\",\\"pb_value\\":\\"21\\",\\"lk\\":\\"1\\",\\"lk_value\\":\\"21\\",\\"imt\\":\\"1\\",\\"imt_value\\":\\"60.47\\"},\\"status_gizi\\":[\\"ideal\\"],\\"riwayat_penyakit_sekarang\\":\\"-\\",\\"riwayat_penyakit_dulu\\":[\\"dm\\"],\\"riwayat_penyakit\\":null,\\"riwayat_penyakit_keluarga\\":\\"-\\",\\"riwayat_operasi\\":{\\"status\\":\\"tidak\\",\\"apa\\":\\"\\",\\"kapan\\":\\"\\"},\\"riwayat_pernah_dirawat\\":{\\"status\\":\\"tidak\\",\\"apa\\":\\"\\",\\"kapan\\":\\"\\"},\\"pengkajian_resiko_jatuh\\":{\\"riwayat_jatuh\\":\\"25\\",\\"diagnosa\\":\\"15\\",\\"alat_bantu\\":\\"0\\",\\"iv\\":\\"0\\",\\"berjalan\\":\\"0\\",\\"mental\\":\\"0\\"},\\"petugas_tanggal\\":\\"2025-08-21\\",\\"petugas_nama\\":\\"test\\",\\"petugas_ttd\\":null}"	f	\N	\N	2025-08-21 21:16:11	2025-08-21 22:57:01
\.


--
-- Data for Name: migration; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migration (version, apply_time) FROM stdin;
m000000_000000_base	1755673996
m250820_070509_registrasi	1755674448
m250820_071115_data_form	1755674448
\.


--
-- Data for Name: registrasi; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.registrasi (id_registrasi, no_registrasi, no_rekam_medis, nama_pasien, tanggal_lahir, nik, create_by, create_time_at, update_by, update_time_at) FROM stdin;
2	123	123	dasda	2025-08-20	123123123123123123	\N	2025-08-20 22:27:25	\N	2025-08-20 22:27:32
3	35543	423423	weqw	2025-08-01	213123213213123	\N	2025-08-20 22:28:04	\N	2025-08-20 22:28:04
\.


--
-- Name: data_form_id_form_data_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.data_form_id_form_data_seq', 2, true);


--
-- Name: registrasi_id_registrasi_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.registrasi_id_registrasi_seq', 3, true);


--
-- Name: data_form data_form_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.data_form
    ADD CONSTRAINT data_form_pkey PRIMARY KEY (id_form_data);


--
-- Name: migration migration_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migration
    ADD CONSTRAINT migration_pkey PRIMARY KEY (version);


--
-- Name: registrasi registrasi_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.registrasi
    ADD CONSTRAINT registrasi_pkey PRIMARY KEY (id_registrasi);


--
-- PostgreSQL database dump complete
--

\unrestrict SHaTFMOjtO6FANrLwVa02V2mfgvt8Kv6DGO24W1QadkXUOlgVULkn192tKZfFrm

