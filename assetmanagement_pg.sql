--
-- PostgreSQL database dump
--

-- Dumped from database version 15.17
-- Dumped by pg_dump version 15.17

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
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
-- Name: categories; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.categories (
    id integer NOT NULL,
    name character varying(100) NOT NULL
);


--
-- Name: categories_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.categories_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: categories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.categories_id_seq OWNED BY public.categories.id;


--
-- Name: company_settings; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.company_settings (
    id integer NOT NULL,
    name character varying(150) NOT NULL,
    logo_path character varying(255)
);


--
-- Name: company_settings_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.company_settings_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: company_settings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.company_settings_id_seq OWNED BY public.company_settings.id;


--
-- Name: item_takings; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.item_takings (
    id integer NOT NULL,
    user_id integer NOT NULL,
    item_id integer NOT NULL,
    quantity integer NOT NULL,
    purpose character varying(255) NOT NULL,
    department character varying(120) NOT NULL,
    taking_date date NOT NULL,
    notes text,
    proof_file character varying(255),
    status character varying(30) DEFAULT 'pending'::character varying NOT NULL,
    approved_by integer,
    approved_at timestamp without time zone,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT item_takings_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying])::text[])))
);


--
-- Name: item_takings_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.item_takings_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: item_takings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.item_takings_id_seq OWNED BY public.item_takings.id;


--
-- Name: items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.items (
    id integer NOT NULL,
    name character varying(120) NOT NULL,
    sku character varying(60),
    stock integer DEFAULT 0,
    price numeric(12,2) DEFAULT 0,
    category_id integer
);


--
-- Name: items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.items_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.items_id_seq OWNED BY public.items.id;


--
-- Name: purchases; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.purchases (
    id integer NOT NULL,
    admin_id integer NOT NULL,
    item_id integer NOT NULL,
    supplier_id integer NOT NULL,
    qty integer NOT NULL,
    price_total numeric(12,2) NOT NULL,
    note_file character varying(255),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    purchase_code character varying(60),
    purchase_date date,
    unit_price numeric(12,2),
    payment_method character varying(30),
    status character varying(20),
    note_text character varying(255),
    item_name character varying(255)
);


--
-- Name: purchases_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.purchases_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: purchases_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.purchases_id_seq OWNED BY public.purchases.id;


--
-- Name: receivings; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.receivings (
    id integer NOT NULL,
    receiver_id integer NOT NULL,
    receiver_name character varying(120) NOT NULL,
    item_id integer NOT NULL,
    supplier_id integer NOT NULL,
    qty integer NOT NULL,
    unit_price numeric(12,2) DEFAULT 0.00,
    total_price numeric(12,2) DEFAULT 0.00,
    payment_method character varying(30),
    status character varying(20),
    note_text character varying(255),
    receiving_date date,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: receivings_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.receivings_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: receivings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.receivings_id_seq OWNED BY public.receivings.id;


--
-- Name: reimbursements; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.reimbursements (
    id integer NOT NULL,
    user_id integer NOT NULL,
    description character varying(255) NOT NULL,
    amount numeric(12,2) NOT NULL,
    receipt_file character varying(255),
    department character varying(120),
    status character varying(10) DEFAULT 'pending'::character varying,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT reimbursements_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying])::text[])))
);


--
-- Name: reimbursements_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.reimbursements_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: reimbursements_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.reimbursements_id_seq OWNED BY public.reimbursements.id;


--
-- Name: requests; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.requests (
    id integer NOT NULL,
    user_id integer NOT NULL,
    item_id integer NOT NULL,
    qty integer NOT NULL,
    note character varying(255),
    status character varying(10) DEFAULT 'pending'::character varying,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    department character varying(120),
    request_date date,
    photo_file character varying(255),
    CONSTRAINT requests_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying])::text[])))
);


--
-- Name: requests_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.requests_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: requests_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.requests_id_seq OWNED BY public.requests.id;


--
-- Name: roles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.roles (
    id integer NOT NULL,
    name character varying(50) NOT NULL
);


--
-- Name: roles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.roles_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: roles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.roles_id_seq OWNED BY public.roles.id;


--
-- Name: stock_movements; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.stock_movements (
    id integer NOT NULL,
    item_id integer NOT NULL,
    type character varying(3) NOT NULL,
    qty integer NOT NULL,
    source character varying(50),
    ref_id integer,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    note_text character varying(255),
    created_by integer,
    CONSTRAINT stock_movements_type_check CHECK (((type)::text = ANY ((ARRAY['in'::character varying, 'out'::character varying])::text[])))
);


--
-- Name: stock_movements_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.stock_movements_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: stock_movements_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.stock_movements_id_seq OWNED BY public.stock_movements.id;


--
-- Name: stock_movements_proofs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.stock_movements_proofs (
    id integer NOT NULL,
    movement_id integer NOT NULL,
    file_path character varying(255) NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: stock_movements_proofs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.stock_movements_proofs_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: stock_movements_proofs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.stock_movements_proofs_id_seq OWNED BY public.stock_movements_proofs.id;


--
-- Name: suppliers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.suppliers (
    id integer NOT NULL,
    name character varying(120) NOT NULL,
    contact character varying(120),
    email character varying(120),
    pic_name character varying(120),
    pic_title character varying(120),
    phone character varying(60),
    payment_method character varying(30),
    status character varying(30),
    address character varying(255),
    supply_type character varying(120)
);


--
-- Name: suppliers_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.suppliers_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: suppliers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.suppliers_id_seq OWNED BY public.suppliers.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id integer NOT NULL,
    name character varying(100) NOT NULL,
    email character varying(120) NOT NULL,
    password_hash character varying(255) NOT NULL,
    role_id integer NOT NULL,
    username character varying(60),
    phone character varying(30),
    job_title character varying(100),
    department character varying(100)
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    AS integer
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
-- Name: categories id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories ALTER COLUMN id SET DEFAULT nextval('public.categories_id_seq'::regclass);


--
-- Name: company_settings id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_settings ALTER COLUMN id SET DEFAULT nextval('public.company_settings_id_seq'::regclass);


--
-- Name: item_takings id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_takings ALTER COLUMN id SET DEFAULT nextval('public.item_takings_id_seq'::regclass);


--
-- Name: items id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.items ALTER COLUMN id SET DEFAULT nextval('public.items_id_seq'::regclass);


--
-- Name: purchases id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases ALTER COLUMN id SET DEFAULT nextval('public.purchases_id_seq'::regclass);


--
-- Name: receivings id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.receivings ALTER COLUMN id SET DEFAULT nextval('public.receivings_id_seq'::regclass);


--
-- Name: reimbursements id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reimbursements ALTER COLUMN id SET DEFAULT nextval('public.reimbursements_id_seq'::regclass);


--
-- Name: requests id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.requests ALTER COLUMN id SET DEFAULT nextval('public.requests_id_seq'::regclass);


--
-- Name: roles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles ALTER COLUMN id SET DEFAULT nextval('public.roles_id_seq'::regclass);


--
-- Name: stock_movements id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements ALTER COLUMN id SET DEFAULT nextval('public.stock_movements_id_seq'::regclass);


--
-- Name: stock_movements_proofs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements_proofs ALTER COLUMN id SET DEFAULT nextval('public.stock_movements_proofs_id_seq'::regclass);


--
-- Name: suppliers id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.suppliers ALTER COLUMN id SET DEFAULT nextval('public.suppliers_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.categories VALUES (1, 'Elektronik');
INSERT INTO public.categories VALUES (2, 'Furniture');


--
-- Data for Name: company_settings; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.company_settings VALUES (1, 'PT NHM', NULL);


--
-- Data for Name: item_takings; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: items; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.items VALUES (1, 'Laptop', 'IT-001', 10041, 0.00, NULL);
INSERT INTO public.items VALUES (2, 'Mouse', 'IT-002', 90, 0.00, NULL);
INSERT INTO public.items VALUES (3, 'Keyboard', 'IT-003', 100020, 0.00, NULL);
INSERT INTO public.items VALUES (4, 'Laptop Acer Aspire 5', 'LAP-ACER-A5', 10, 0.00, 1);
INSERT INTO public.items VALUES (5, 'Printer Epson L3110', 'PRN-EP-L3110', 5, 0.00, 1);
INSERT INTO public.items VALUES (6, 'Meja Kantor Kayu', 'MEJ-KAY-01', 15, 0.00, 2);
INSERT INTO public.items VALUES (7, 'Kursi Putar Hitam', 'KRS-PTR-HTM', 20, 0.00, 2);
INSERT INTO public.items VALUES (8, 'Proyektor BenQ MX532', 'PRJ-BQ-532', 3, 0.00, 1);


--
-- Data for Name: purchases; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: receivings; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: reimbursements; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: requests; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.roles VALUES (2, 'admin_stok');
INSERT INTO public.roles VALUES (1, 'admin_utama');
INSERT INTO public.roles VALUES (3, 'atasan');
INSERT INTO public.roles VALUES (4, 'user');


--
-- Data for Name: stock_movements; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.stock_movements VALUES (1, 1, 'in', 12, 'manual', NULL, '2025-11-14 12:51:54', NULL, NULL);
INSERT INTO public.stock_movements VALUES (2, 1, 'in', 6, 'manual', NULL, '2025-11-14 12:55:15', NULL, NULL);
INSERT INTO public.stock_movements VALUES (3, 1, 'in', 6, 'manual', NULL, '2025-11-14 13:36:42', NULL, NULL);
INSERT INTO public.stock_movements VALUES (4, 3, 'in', 10, 'manual', NULL, '2025-11-14 13:36:56', NULL, NULL);
INSERT INTO public.stock_movements VALUES (5, 3, 'out', 10, 'request', 1, '2025-11-14 13:41:02', NULL, NULL);
INSERT INTO public.stock_movements VALUES (6, 3, 'in', 1, 'purchase', 1, '2025-11-14 13:57:28', NULL, NULL);
INSERT INTO public.stock_movements VALUES (7, 1, 'in', 1, 'purchase', 2, '2025-11-14 14:43:39', NULL, NULL);
INSERT INTO public.stock_movements VALUES (8, 1, 'out', 1, 'request', 2, '2025-11-14 14:45:11', NULL, NULL);
INSERT INTO public.stock_movements VALUES (9, 1, 'in', 1, 'purchase', 3, '2025-11-14 14:49:40', NULL, NULL);
INSERT INTO public.stock_movements VALUES (10, 1, 'out', 1, 'request', 3, '2025-11-14 14:51:29', NULL, NULL);
INSERT INTO public.stock_movements VALUES (11, 1, 'in', 10, 'manual', NULL, '2025-11-14 14:52:03', NULL, NULL);
INSERT INTO public.stock_movements VALUES (12, 2, 'in', 1, 'purchase', 4, '2025-11-14 14:54:27', NULL, NULL);
INSERT INTO public.stock_movements VALUES (13, 3, 'in', 10, 'manual', NULL, '2025-11-14 14:55:13', NULL, NULL);
INSERT INTO public.stock_movements VALUES (14, 3, 'out', 1, 'request', 4, '2025-11-14 14:56:32', NULL, NULL);
INSERT INTO public.stock_movements VALUES (15, 1, 'in', 10000, 'purchase', 5, '2025-11-14 15:44:36', NULL, NULL);
INSERT INTO public.stock_movements VALUES (16, 3, 'in', 100000, 'receiving', 1, '2025-11-14 15:52:44', NULL, NULL);
INSERT INTO public.stock_movements VALUES (17, 2, 'in', 23, 'manual', NULL, '2025-11-13 17:00:00', '', NULL);
INSERT INTO public.stock_movements VALUES (18, 2, 'in', 23, 'manual', NULL, '2025-11-13 17:00:00', '', NULL);
INSERT INTO public.stock_movements VALUES (19, 1, 'in', 2, 'manual', NULL, '2025-11-13 17:00:00', '', NULL);
INSERT INTO public.stock_movements VALUES (20, 2, 'in', 23, 'manual', NULL, '2025-11-13 17:00:00', '', NULL);


--
-- Data for Name: stock_movements_proofs; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.stock_movements_proofs VALUES (1, 13, 'uploads/20251114_145513_1028_WhatsApp_Image_2025-11-13_at_20.09.33.jpeg', '2025-11-14 14:55:13');


--
-- Data for Name: suppliers; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.suppliers VALUES (1, 'PT Sumber Teknologi', '0812-3456-7890', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.users VALUES (1, 'Admin Utama', 'admin@demo.com', '$2y$10$K/cwo0dfZ3G24aL5vbc7iutTGFrNeU.dPwIMcyW3Ho0P5ZvihFZ1K', 1, NULL, NULL, NULL, NULL);
INSERT INTO public.users VALUES (2, 'Admin Stok', 'stok@demo.com', '$2y$10$o2hvsDljzdw63uI3DZcPd.5abluB.3rjGcdJGtPlWoBM34afXB/hO', 2, NULL, NULL, NULL, NULL);
INSERT INTO public.users VALUES (3, 'Atasan', 'atasan@demo.com', '$2y$10$.kZ/1rYou/h8FzkZEDAjaOUNgjL0bn05.RU.JRWBGn2xTGm/bd41C', 3, NULL, NULL, NULL, NULL);
INSERT INTO public.users VALUES (4, 'User', 'user@demo.com', '$2y$10$AgAsvPp9nPkNfpRSza7yNemPuuRhBkf8C8uJ5jTUr03yz5PHsJByC', 4, NULL, NULL, NULL, NULL);


--
-- Name: categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.categories_id_seq', 2, true);


--
-- Name: company_settings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.company_settings_id_seq', 1, true);


--
-- Name: item_takings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.item_takings_id_seq', 1, true);


--
-- Name: items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.items_id_seq', 8, true);


--
-- Name: purchases_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.purchases_id_seq', 1, true);


--
-- Name: receivings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.receivings_id_seq', 1, true);


--
-- Name: reimbursements_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.reimbursements_id_seq', 1, true);


--
-- Name: requests_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.requests_id_seq', 1, true);


--
-- Name: roles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.roles_id_seq', 4, true);


--
-- Name: stock_movements_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.stock_movements_id_seq', 20, true);


--
-- Name: stock_movements_proofs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.stock_movements_proofs_id_seq', 1, true);


--
-- Name: suppliers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.suppliers_id_seq', 1, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 4, true);


--
-- Name: categories categories_name_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_name_key UNIQUE (name);


--
-- Name: categories categories_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_pkey PRIMARY KEY (id);


--
-- Name: company_settings company_settings_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.company_settings
    ADD CONSTRAINT company_settings_pkey PRIMARY KEY (id);


--
-- Name: item_takings item_takings_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_takings
    ADD CONSTRAINT item_takings_pkey PRIMARY KEY (id);


--
-- Name: items items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.items
    ADD CONSTRAINT items_pkey PRIMARY KEY (id);


--
-- Name: items items_sku_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.items
    ADD CONSTRAINT items_sku_key UNIQUE (sku);


--
-- Name: purchases purchases_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases
    ADD CONSTRAINT purchases_pkey PRIMARY KEY (id);


--
-- Name: receivings receivings_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.receivings
    ADD CONSTRAINT receivings_pkey PRIMARY KEY (id);


--
-- Name: reimbursements reimbursements_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reimbursements
    ADD CONSTRAINT reimbursements_pkey PRIMARY KEY (id);


--
-- Name: requests requests_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.requests
    ADD CONSTRAINT requests_pkey PRIMARY KEY (id);


--
-- Name: roles roles_name_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_name_key UNIQUE (name);


--
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id);


--
-- Name: stock_movements stock_movements_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements
    ADD CONSTRAINT stock_movements_pkey PRIMARY KEY (id);


--
-- Name: stock_movements_proofs stock_movements_proofs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements_proofs
    ADD CONSTRAINT stock_movements_proofs_pkey PRIMARY KEY (id);


--
-- Name: suppliers suppliers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.suppliers
    ADD CONSTRAINT suppliers_pkey PRIMARY KEY (id);


--
-- Name: users users_email_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_key UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: users users_username_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_username_key UNIQUE (username);


--
-- Name: items fk_items_category; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.items
    ADD CONSTRAINT fk_items_category FOREIGN KEY (category_id) REFERENCES public.categories(id);


--
-- Name: stock_movements_proofs fk_movement_proof; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements_proofs
    ADD CONSTRAINT fk_movement_proof FOREIGN KEY (movement_id) REFERENCES public.stock_movements(id);


--
-- Name: purchases fk_purchases_admin; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases
    ADD CONSTRAINT fk_purchases_admin FOREIGN KEY (admin_id) REFERENCES public.users(id);


--
-- Name: purchases fk_purchases_item; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases
    ADD CONSTRAINT fk_purchases_item FOREIGN KEY (item_id) REFERENCES public.items(id);


--
-- Name: purchases fk_purchases_supplier; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.purchases
    ADD CONSTRAINT fk_purchases_supplier FOREIGN KEY (supplier_id) REFERENCES public.suppliers(id);


--
-- Name: receivings fk_receivings_item; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.receivings
    ADD CONSTRAINT fk_receivings_item FOREIGN KEY (item_id) REFERENCES public.items(id);


--
-- Name: receivings fk_receivings_receiver; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.receivings
    ADD CONSTRAINT fk_receivings_receiver FOREIGN KEY (receiver_id) REFERENCES public.users(id);


--
-- Name: receivings fk_receivings_supplier; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.receivings
    ADD CONSTRAINT fk_receivings_supplier FOREIGN KEY (supplier_id) REFERENCES public.suppliers(id);


--
-- Name: reimbursements fk_reimbursements_user; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.reimbursements
    ADD CONSTRAINT fk_reimbursements_user FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: requests fk_requests_item; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.requests
    ADD CONSTRAINT fk_requests_item FOREIGN KEY (item_id) REFERENCES public.items(id);


--
-- Name: requests fk_requests_user; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.requests
    ADD CONSTRAINT fk_requests_user FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: stock_movements fk_stock_movements_item; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements
    ADD CONSTRAINT fk_stock_movements_item FOREIGN KEY (item_id) REFERENCES public.items(id);


--
-- Name: stock_movements fk_stock_movements_user; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_movements
    ADD CONSTRAINT fk_stock_movements_user FOREIGN KEY (created_by) REFERENCES public.users(id);


--
-- Name: item_takings fk_taking_admin; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_takings
    ADD CONSTRAINT fk_taking_admin FOREIGN KEY (approved_by) REFERENCES public.users(id);


--
-- Name: item_takings fk_taking_item; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_takings
    ADD CONSTRAINT fk_taking_item FOREIGN KEY (item_id) REFERENCES public.items(id);


--
-- Name: item_takings fk_taking_user; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.item_takings
    ADD CONSTRAINT fk_taking_user FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: users fk_users_role; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES public.roles(id);


--
-- PostgreSQL database dump complete
--

\unrestrict 9DxPa4TMGveucIGCagWEaRlcllQ1lsUroKm50bfeGsSoPsBPu1EjA8bSsaK4PfM

