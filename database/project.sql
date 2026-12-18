create database if not exists project;
use project;

create table if not exists satuan(
idsatuan int auto_increment primary key,
nama_satuan varchar(45),
status tinyint
);

create table if not exists vendor(
idvendor int auto_increment primary key,
nama_vendor varchar(100),
badan_hukum char(1),
status char(1)
);

create table if not exists role(
idrole int auto_increment primary key,
nama_role varchar(100)
);

create table if not exists barang(
idbarang int auto_increment primary key,
jenis char(1),
nama varchar(45),
idsatuan int references satuan(idsatuan),
status tinyint,
harga int
);

create table if not exists kartu_stok(
idkartu_stok bigint auto_increment primary key,
jenis_transaksi char(1),
masuk int,
keluar int,
stock int,
created_at timestamp,
idtransaksi int,
idbarang int references barang(idbarang)
);

create table if not exists user(
iduser int auto_increment primary key,
username varchar(45),
password varchar(100),
idrole int references role(idrole)
);

create table if not exists margin_penjualan(
idmargin_penjualan int auto_increment primary key,
created_at timestamp,
persen double,
status tinyint,
iduser int references user(iduser),
updated_at timestamp
);

create table if not exists penjualan(
idpenjualan int auto_increment primary key,
created_at timestamp,
subtotal_nilai int,
ppn int,
total_nilai int,
iduser int references user(iduser),
idmargin_penjualan int references margin_penjualan(idmargin_penjualan)
);

create table if not exists detail_penjualan(
iddetail_penjualan int auto_increment primary key,
harga_satuan int,
jumlah int,
subtotal int,
penjualan_idpenjualan int references penjualan(idpenjualan),
idbarang int references barang(idbarang)
);

create table if not exists pengadaan(
idpengadaan int auto_increment primary key,
timestamp timestamp,
user_iduser int references user(iduser),
status char(1),
vendor_idvendor int references vendor(idvendor),
subtotal_nilai int,
ppn int,
total_nilai int
);

create table if not exists detail_pengadaan(
iddetail_pengadaan int auto_increment primary key,
harga_satuan int, 
jumlah int,
sub_total int,
idbarang int references barang(idbarang),
idpengadaan int references pengadaan(idpengadaan)
);

create table if not exists penerimaan(
idpenerimaan int auto_increment primary key,
created_at timestamp,
status char(1),
idpengadaan int references pengadaan(idpengadaan),
iduser int references user(iduser)
);

create table if not exists detail_penerimaan(
iddetail_penerimaan int auto_increment primary key,
idpenerimaan int references penerimaan(idpenerimaan),
barang_idbarang int references barang(idbarang),
jumlah_terima int,
harga_satuan_terima int,
sub_total_terima int
);

create table if not exists `retur`(
idretur int auto_increment primary key,
created_at timestamp,
idpenerimaan int references penerimaan(idpenerimaan),
iduser int references user(iduser)
);

create table if not exists detail_retur(
iddetail_retur int auto_increment primary key,
jumlah int,
alasan varchar(200),
idretur int references `retur`(idretur),
iddetail_penerimaan int references detail_penerimaan(iddetail_penerimaan)
);

-- DML section

insert into satuan(nama_satuan, status) values
('l', 1),
('kg', 1),
('pcs', 1);

insert into vendor(nama_vendor, badan_hukum, status) values
('PT Mustika Citra Rasa', 'a', 1),
('PT Nippon Indosari Corpindo Tbk', 'a', 1),
('CV Amanda', 'b', 1),
('Toko Kue Laritta', 'c', 1);

insert into role(nama_role) values
('staff'),
('admin'),
('customer'),
('kasir');

insert into barang(jenis, nama, idsatuan, status, harga) values
('a', 'Kue Matcha', 2, 1, 100000),
('a', 'Kue Cokelat', 2, 1, 70000),
('b', 'Fudgy Brownies', 2, 1, 50000),
('c', 'Croisssant', 3, 1, 15000);

insert into user(username, password, idrole) values
('admin', 'password123', 2),
('staff', 'password123', 1),
('customer', 'password123', 3),
('kasir', 'password123', 4);

-- VIEW ======================================================================================================================================

create or replace view v_satuan
as select idsatuan as 'No.', nama_satuan as 'Satuan', case when status = 1 then 'Aktif' else 'Nonaktif' end as 'Status Satuan'
from satuan order by idsatuan;

create or replace view v_vendor
as select idvendor 'No.', nama_vendor 'Vendor', case when badan_hukum = 'a' then 'PT' when badan_hukum = 'b' then 'CV' when badan_hukum = 'c' then 'Toko' end as 'Jenis Badan Hukum',
case when status = 1 then 'Aktif' else 'Nonaktif' end as 'Status Vendor'
from vendor order by idvendor;

create or replace view v_role as select idrole 'No.', nama_role 'Role' from role order by idrole;

create or replace view v_barang
as select idbarang 'No.', case when jenis = 'a' then 'Kue' when jenis = 'b' then 'Brownies' when jenis = 'c' then 'Roti' end as 'Jenis Produk', nama 'Produk', idsatuan 'Kode Satuan',
case when status = 1 then 'Aktif' else 'Nonaktif' end as 'Status Produk', harga 'Harga Produk'
from barang order by idbarang;

create or replace view v_user as select iduser 'Kode Pengguna', username 'Nama Pengguna', password 'Kata Sandi', idrole 'Kode Role'
from user order by iduser;

create or replace view v_marginpenjualan as select idmargin_penjualan as 'No.', created_at 'Dibuat', persen 'Persentase',
case when status = 1 then 'Aktif' else 'Nonaktif' end as 'Status Margin', iduser 'Kode Pengguna' from margin_penjualan order by idmargin_penjualan;

create or replace view v_pengadaan
as select idpengadaan 'No.', timestamp as 'Waktu', user_iduser 'Kode Pengguna', case status when 'P' then 'Proses' when 'S' then 'Selesai' when 'B' then 'Batal' else status end as 'Status Pengadaan',
vendor_idvendor 'Kode Vendor', subtotal_nilai 'Total Pengadaan', ppn 'Pajak', total_nilai 'Total Pajak' from pengadaan order by idpengadaan;

create or replace view v_penerimaan as select idpenerimaan 'No.', created_at 'Dibuat', case status when 'S' then 'Selesai' else status end as 'Status Penerimaan',
idpengadaan 'Kode Pengadaan', iduser 'Kode Pengguna' from penerimaan order by idpenerimaan;

create or replace view v_penjualan as select idpenjualan 'No.', created_at 'Dibuat', subtotal_nilai 'Total', ppn 'Pajak', total_nilai 'Total Pajak', iduser 'Kode Pengguna',
idmargin_penjualan 'Kode Margin' from penjualan order by idpenjualan;

create or replace view v_katalog as select b.idbarang 'No.', b.nama 'Produk', case when b.jenis = 'a' then 'Kue' when b.jenis = 'b' then 'Brownies' when b.jenis = 'c' then 'Roti' end as 'Jenis',
s.nama_satuan 'Satuan', ifnull((select k.stock from kartu_stok k where k.idbarang = b.idbarang order by k.idkartu_stok desc limit 1), 0) as 'Stok', fn_harga_jual(b.harga) as 'Harga' from barang b
left join satuan s on s.idsatuan = b.idsatuan where b.status = 1;

create or replace view v_kartustok as select idkartu_stok 'Kode', jenis_transaksi 'Jenis', masuk 'Barang Masuk', keluar 'Barang Keluar', stock 'Stok', created_at 'Tanggal',
idtransaksi 'Kode Transaksi', idbarang 'Kode Barang' from kartu_stok order by 'Kode';

-- penerimaan controller
create or replace view v_dropdownpenerimaan as select p.idpengadaan, p.timestamp, v.nama_vendor
from pengadaan p join vendor v on v.idvendor = p.vendor_idvendor where p.status = 'P' order by p.idpengadaan;

create or replace view v_detailpenerimaan as select r.idpenerimaan, r.created_at, r.idpengadaan, u.username, d.iddetail_penerimaan,
d.barang_idbarang, b.nama, d.jumlah_terima, d.harga_satuan_terima, d.sub_total_terima
from penerimaan r left join user u on u.iduser = r.iduser left join detail_penerimaan d on d.idpenerimaan = r.idpenerimaan
left join barang b on b.idbarang = d.barang_idbarang order by d.iddetail_penerimaan;

create or replace view v_sisapenerimaan
as select dp.idpengadaan, b.idbarang, b.nama, sum(dp.jumlah) as pesan, ifnull((select sum(d.jumlah_terima) from detail_penerimaan d
			join penerimaan r on r.idpenerimaan = d.idpenerimaan where r.idpengadaan = dp.idpengadaan and d.barang_idbarang = b.idbarang), 0) as terima
from detail_pengadaan dp join barang b on b.idbarang = dp.idbarang group by dp.idpengadaan, b.idbarang, b.nama having pesan > terima;

-- pengadaan controller
create or replace view v_dropdownpengadaan as select idvendor, nama_vendor from vendor where status = 1 order by nama_vendor;

create or replace view v_detail_pengadaan as select p.idpengadaan, p.timestamp, p.user_iduser, p.status,p.vendor_idvendor,
p.subtotal_nilai, p.ppn, p.total_nilai, v.nama_vendor, u.username, d.iddetail_pengadaan, d.idbarang, d.harga_satuan, d.jumlah,d.sub_total, b.nama 
from pengadaan p left join vendor v on v.idvendor = p.vendor_idvendor left join user u on u.iduser = p.user_iduser
left join detail_pengadaan d on d.idpengadaan = p.idpengadaan left join barang b on b.idbarang = d.idbarang;

create or replace view v_barang_aktif as select idbarang, nama from barang where status = 1 order by nama;

-- penjualan controller
create or replace view v_detail_penjualan as select p.idpenjualan, p.created_at, p.subtotal_nilai, p.ppn, p.total_nilai, p.iduser,
p.idmargin_penjualan, u.username, d.iddetail_penjualan, d.idbarang, d.harga_satuan, d.jumlah, d.subtotal, b.nama
from penjualan p join user u on u.iduser = p.iduser left join detail_penjualan d on d.penjualan_idpenjualan = p.idpenjualan left join barang b on b.idbarang = d.idbarang;

-- INSERT TRANSAKSI ======================================================================================================================================

insert into margin_penjualan(created_at, persen, status, iduser) values(now(), 0.10, 1, 1);
insert into pengadaan(timestamp, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai) values(now(), 2, 1, 1, 100000, 11, 111000);
insert into penerimaan(created_at, status, idpengadaan, iduser) values(now(), 1, 1, 2);
insert into penjualan(created_at, subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan) values(now(), 100000, 11, 11000, 4, 1);
insert into detail_pengadaan(harga_satuan, jumlah, sub_total, idbarang, idpengadaan) values(100000, 1, 100000, 1, 1);
insert into detail_penerimaan(idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima) values (1, 1, 1, 100000, 100000);
insert into detail_penjualan(harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang) values(100000, 1, 100000, 1, 1);

-- update ======================================================================================================================================

update pengadaan set status = 'S' where status = '1';
update penerimaan set status = 'S' where status = '1';
update penjualan set total_nilai = 111000 where idpenjualan = 1 and subtotal_nilai = 100000 and total_nilai = 11000;
update user set password = 'password123' where password is null;

-- SP ======================================================================================================================================

delimiter $$
-- sp barang
create procedure sp_insertbarang(in p_jenis char(1), in p_nama varchar(45), in p_idsatuan int, in p_status tinyint, in p_harga int)
begin
    insert into barang(jenis, nama, idsatuan, status, harga) values(p_jenis, p_nama, p_idsatuan, p_status, p_harga);
end$$

create procedure sp_updatebarang(in p_idbarang int, in p_jenis char(1), in p_nama varchar(45), in p_idsatuan int, in p_status tinyint, in p_harga int)
begin
    update barang set jenis = p_jenis, nama = p_nama, idsatuan = p_idsatuan, status = p_status, harga = p_harga
    where idbarang = p_idbarang;
end$$

create procedure sp_deletebarang(in p_idbarang int)
begin
    if exists (select 1 from detail_pengadaan where idbarang = p_idbarang)
       or exists (select 1 from detail_penerimaan where barang_idbarang = p_idbarang)
       or exists (select 1 from detail_penjualan where idbarang = p_idbarang)
       or exists (select 1 from kartu_stok where idbarang = p_idbarang) then
        select 'Barang sudah dipakai transaksi, ubah statusnya jadi Nonaktif saja' as pesan;
    else
        delete from barang where idbarang = p_idbarang;
        select 'OK' as pesan;
    end if;
end$$

-- sp satuan 
create procedure sp_insertsatuan(in p_nama_satuan varchar(45), in p_status tinyint)
begin
    insert into satuan(nama_satuan, status) values(p_nama_satuan, p_status);
end$$

create procedure sp_updatesatuan(in p_idsatuan int, in p_nama_satuan varchar(45), in p_status tinyint)
begin
    update satuan set nama_satuan = p_nama_satuan, status = p_status
    where idsatuan = p_idsatuan;
end$$

create procedure sp_deletesatuan(in p_idsatuan int)
begin
    if exists (select 1 from barang where idsatuan = p_idsatuan) then
        select 'Satuan masih dipakai barang, ubah statusnya jadi Nonaktif saja' as pesan;
    else
        delete from satuan where idsatuan = p_idsatuan;
        select 'OK' as pesan;
    end if;
end$$

-- sp user
create procedure sp_insertuser(in p_username varchar(45), in p_password varchar(100), in p_idrole int)
begin
    insert into user(username, password, idrole) values(p_username, p_password, p_idrole);
end$$

create procedure sp_updateuser(in p_iduser int, in p_username varchar(45), in p_password varchar(100), in p_idrole int)
begin
    update user
    set username = p_username, password = if(p_password is null or p_password = '', password, p_password), idrole = p_idrole
    where iduser = p_iduser;
end$$

create procedure sp_deleteuser(in p_iduser int)
begin
    if exists (select 1 from penjualan where iduser = p_iduser)
       or exists (select 1 from pengadaan where user_iduser = p_iduser)
       or exists (select 1 from penerimaan where iduser = p_iduser)
       or exists (select 1 from margin_penjualan where iduser = p_iduser) then
        select 'User sudah punya data transaksi, tidak bisa dihapus' as pesan;
    else
        delete from user where iduser = p_iduser;
        select 'OK' as pesan;
    end if;
end$$

-- sp vendor
create procedure sp_insertvendor(in p_nama_vendor varchar(100), in p_badan_hukum char(1), in p_status char(1))
begin
    insert into vendor(nama_vendor, badan_hukum, status) values(p_nama_vendor, p_badan_hukum, p_status);
end$$

create procedure sp_updatevendor(in p_idvendor int, in p_nama_vendor varchar(100), in p_badan_hukum char(1), in p_status char(1))
begin
    update vendor set nama_vendor = p_nama_vendor, badan_hukum = p_badan_hukum, status = p_status
    where idvendor = p_idvendor;
end$$

create procedure sp_deletevendor(in p_idvendor int)
begin
    if exists (select 1 from pengadaan where vendor_idvendor = p_idvendor) then
        select 'Vendor sudah punya pengadaan, ubah statusnya jadi Nonaktif saja' as pesan;
    else
        delete from vendor where idvendor = p_idvendor;
        select 'OK' as pesan;
    end if;
end$$

-- sp margin
create procedure sp_insertmargin(in p_persen double, in p_status tinyint, in p_iduser int)
begin
    if p_status = 1 then
        update margin_penjualan set status = 0 where status = 1;
    end if;
    insert into margin_penjualan(created_at, persen, status, iduser, updated_at)
    values(now(), p_persen, p_status, p_iduser, now());
end$$

create procedure sp_updatemargin(in p_idmargin int, in p_persen double, in p_status tinyint)
begin
    if p_status = 1 then
        update margin_penjualan set status = 0
        where status = 1 and idmargin_penjualan <> p_idmargin;
    end if;
    update margin_penjualan set persen = p_persen, status = p_status, updated_at = now()
    where idmargin_penjualan = p_idmargin;
end$$

create procedure sp_deletemargin(in p_idmargin int)
begin
    if exists (select 1 from penjualan where idmargin_penjualan = p_idmargin) then
        select 'Margin sudah dipakai penjualan, ubah statusnya jadi Nonaktif saja' as pesan;
    else
        delete from margin_penjualan where idmargin_penjualan = p_idmargin;
        select 'OK' as pesan;
    end if;
end$$

-- sp pengadaan
create procedure sp_insert_pengadaan(in p_user_iduser int, in p_vendor_idvendor int)
begin
    insert into pengadaan(timestamp, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai)
    values(now(), p_user_iduser, 'P', p_vendor_idvendor, 0, 11, 0);
end$$

create procedure sp_insert_detail_pengadaan(in p_idpengadaan int, in p_idbarang int, in p_jumlah int)
begin
    declare v_status char(1);
    declare v_harga int default 0;

    select status into v_status from pengadaan where idpengadaan = p_idpengadaan;

    if v_status is null then
        select 'Pengadaan tidak ditemukan' as pesan;
    elseif v_status <> 'P' then
        select 'Pengadaan sudah selesai atau dibatalkan' as pesan;
    elseif p_jumlah is null or p_jumlah <= 0 then
        select 'Jumlah harus lebih dari 0' as pesan;
    elseif not exists (select 1 from barang where idbarang = p_idbarang and status = 1) then
        select 'Barang tidak ditemukan atau nonaktif' as pesan;
    else
        select ifnull(harga, 0) into v_harga from barang where idbarang = p_idbarang;

        insert into detail_pengadaan(harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
        values(v_harga, p_jumlah, fn_hitungsubtotal(v_harga, p_jumlah), p_idbarang, p_idpengadaan);
        select 'OK' as pesan;
    end if;
end$$

create procedure sp_update_status_pengadaan(in p_idpengadaan int, in p_status char(1))
begin
    declare v_status char(1);

    select status into v_status from pengadaan where idpengadaan = p_idpengadaan;

    if v_status is null then
        select 'Pengadaan tidak ditemukan' as pesan;
    elseif p_status <> 'B' then
        select 'Status hanya bisa diubah menjadi Batal' as pesan;
    elseif v_status <> 'P' then
        select 'Hanya pengadaan berstatus Proses yang bisa dibatalkan' as pesan;
    elseif exists (select 1 from penerimaan where idpengadaan = p_idpengadaan) then
        select 'Pengadaan sudah memiliki penerimaan, tidak bisa dibatalkan' as pesan;
    else
        update pengadaan set status = 'B' where idpengadaan = p_idpengadaan;
        select 'OK' as pesan;
    end if;
end$$

-- sp penerimaan
create procedure sp_insert_penerimaan(in p_idpengadaan int, in p_iduser int)
begin
    declare v_status char(1);

    select status into v_status from pengadaan where idpengadaan = p_idpengadaan;

    if v_status is null then
        select 'Pengadaan tidak ditemukan' as pesan;
    elseif v_status <> 'P' then
        select 'Pengadaan sudah selesai atau dibatalkan' as pesan;
    else
        insert into penerimaan(created_at, status, idpengadaan, iduser)
        values(now(), 'S', p_idpengadaan, p_iduser);
        select 'OK' as pesan;
    end if;
end$$

create procedure sp_insert_detail_penerimaan(in p_idpenerimaan int, in p_barang_idbarang int, in p_jumlah_terima int)
begin
    declare v_idpengadaan int;
    declare v_jml_pesan int default 0;
    declare v_jml_sudah_terima int default 0;
    declare v_sisa int default 0;
    declare v_harga int default 0;

    select idpengadaan into v_idpengadaan from penerimaan where idpenerimaan = p_idpenerimaan;

    if v_idpengadaan is null then
        select 'Penerimaan tidak ditemukan' as pesan;
    else
        select ifnull(sum(jumlah), 0), max(harga_satuan) into v_jml_pesan, v_harga
        from detail_pengadaan
        where idpengadaan = v_idpengadaan and idbarang = p_barang_idbarang;

        select ifnull(sum(d.jumlah_terima), 0) into v_jml_sudah_terima
        from detail_penerimaan d
        join penerimaan p on d.idpenerimaan = p.idpenerimaan
        where p.idpengadaan = v_idpengadaan and d.barang_idbarang = p_barang_idbarang;

        set v_sisa = v_jml_pesan - v_jml_sudah_terima;

        if v_jml_pesan <= 0 then
            select 'Barang tidak ada pada pengadaan ini' as pesan;
        elseif p_jumlah_terima is null or p_jumlah_terima <= 0 or p_jumlah_terima > v_sisa then
            select 'Jumlah terima melebihi sisa pengadaan atau tidak valid' as pesan;
        else
            insert into detail_penerimaan(idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
            values(p_idpenerimaan, p_barang_idbarang, p_jumlah_terima, ifnull(v_harga, 0), fn_hitungsubtotal(ifnull(v_harga, 0), p_jumlah_terima));
            select 'OK' as pesan;
        end if;
    end if;
end$$

-- sp penjualan
create procedure sp_insert_penjualan(in p_iduser int)
begin
    declare v_idmargin int;

    select idmargin_penjualan into v_idmargin
    from margin_penjualan
    where status = 1
    order by idmargin_penjualan desc
    limit 1;

    if v_idmargin is null then
        select 'Tidak ada margin penjualan yang aktif' as pesan;
    else
        insert into penjualan(created_at, subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
        values(now(), 0, 11, 0, p_iduser, v_idmargin);
        select 'OK' as pesan;
    end if;
end$$

create procedure sp_insert_detail_penjualan(in p_idpenjualan int, in p_idbarang int, in p_jumlah int)
begin
    declare v_harga_dasar int default 0;
    declare v_harga_jual int default 0;
    declare v_stok int default 0;

    if not exists (select 1 from penjualan where idpenjualan = p_idpenjualan) then
        select 'Penjualan tidak ditemukan' as pesan;
    elseif p_jumlah is null or p_jumlah <= 0 then
        select 'Jumlah harus lebih dari 0' as pesan;
    elseif not exists (select 1 from barang where idbarang = p_idbarang and status = 1) then
        select 'Barang tidak ditemukan atau nonaktif' as pesan;
    else
        select ifnull(stock, 0) into v_stok
        from kartu_stok
        where idbarang = p_idbarang
        order by idkartu_stok desc
        limit 1;

        if v_stok < p_jumlah then
            select 'Stok barang tidak mencukupi untuk penjualan' as pesan;
        else
            select ifnull(harga, 0) into v_harga_dasar from barang where idbarang = p_idbarang;
            set v_harga_jual = fn_harga_jual(v_harga_dasar);

            insert into detail_penjualan(harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
            values(v_harga_jual, p_jumlah, fn_hitungsubtotal(v_harga_jual, p_jumlah), p_idpenjualan, p_idbarang);
            select 'OK' as pesan;
        end if;
    end if;
end$$

-- sp role
create procedure sp_insertrole(in p_nama_role varchar(100))
begin
    insert into role(nama_role) values(p_nama_role);
end$$

create procedure sp_updaterole(in p_idrole int, in p_nama_role varchar(100))
begin
    update role set nama_role = p_nama_role where idrole = p_idrole;
end$$

create procedure sp_deleterole(in p_idrole int)
begin
    if p_idrole <= 4 then
        select 'Role bawaan (staff, admin, customer, kasir) tidak boleh dihapus' as pesan;
    elseif exists (select 1 from user where idrole = p_idrole) then
        select 'Role masih dipakai user' as pesan;
    else
        delete from role where idrole = p_idrole;
        select 'OK' as pesan;
    end if;
end$$

delimiter ;

-- FUNCTION ======================================================================================================================================
delimiter $$

create function fn_hitungsubtotal(p_harga int, p_jumlah int)
returns int
deterministic
begin
    return ifnull(p_harga, 0) * ifnull(p_jumlah, 0);
end$$

create function fn_hitungppn(p_subtotal int, p_ppn int)
returns int
deterministic
begin
    return ifnull(p_subtotal, 0) + round(ifnull(p_subtotal, 0) * (ifnull(p_ppn, 0) / 100));
end$$

create function fn_margin_aktif()
returns double
reads sql data
begin
    declare v_persen double default 0;

    select ifnull(persen, 0) into v_persen
    from margin_penjualan
    where status = 1
    order by idmargin_penjualan desc
    limit 1;

    if v_persen > 0 and v_persen < 1 then
        set v_persen = v_persen * 100;
    end if;

    return v_persen;
end$$

delimiter ;

delimiter $$
create function fn_harga_jual(p_harga int)
returns int
deterministic
begin
	declare v_margin int default 0;
    set v_margin = fn_margin_aktif();
    return round(p_harga + (p_harga * v_margin/100));
end $$
delimiter ;

-- TRIGGER ======================================================================================================================================

delimiter $$

create trigger trg_detail_pengadaan_after_insert
after insert on detail_pengadaan
for each row
begin
    set @v_sub = 0;
    set @v_ppn = 11;

    select ifnull(sum(sub_total), 0) into @v_sub
    from detail_pengadaan
    where idpengadaan = new.idpengadaan;

    select ifnull(ppn, 11) into @v_ppn from pengadaan where idpengadaan = new.idpengadaan;

    update pengadaan
    set subtotal_nilai = @v_sub,
        total_nilai = fn_hitungppn(@v_sub, @v_ppn)
    where idpengadaan = new.idpengadaan;
end$$

create trigger trg_detail_penerimaan_after_insert
after insert on detail_penerimaan
for each row
begin
    set @v_stok_lalu = 0;
    set @v_idpengadaan = null;
    set @v_total_dipesan = 0;
    set @v_total_diterima = 0;

    select ifnull(stock, 0) into @v_stok_lalu
    from kartu_stok
    where idbarang = new.barang_idbarang
    order by idkartu_stok desc
    limit 1;

    insert into kartu_stok(jenis_transaksi, masuk, keluar, stock, created_at, idtransaksi, idbarang)
    values('M', new.jumlah_terima, 0, @v_stok_lalu + new.jumlah_terima, now(), new.idpenerimaan, new.barang_idbarang);

    select idpengadaan into @v_idpengadaan from penerimaan where idpenerimaan = new.idpenerimaan;

    select ifnull(sum(jumlah), 0) into @v_total_dipesan
    from detail_pengadaan
    where idpengadaan = @v_idpengadaan;

    select ifnull(sum(d.jumlah_terima), 0) into @v_total_diterima
    from detail_penerimaan d
    join penerimaan p on d.idpenerimaan = p.idpenerimaan
    where p.idpengadaan = @v_idpengadaan;

    if @v_total_dipesan > 0 and @v_total_diterima >= @v_total_dipesan then
        update pengadaan set status = 'S' where idpengadaan = @v_idpengadaan;
    else
        update pengadaan set status = 'P' where idpengadaan = @v_idpengadaan;
    end if;
end$$

create trigger trg_detail_penjualan_after_insert
after insert on detail_penjualan
for each row
begin
    set @v_sub = 0;
    set @v_ppn = 11;
    set @v_stok_lalu = 0;

    select ifnull(stock, 0) into @v_stok_lalu
    from kartu_stok
    where idbarang = new.idbarang
    order by idkartu_stok desc
    limit 1;

    insert into kartu_stok(jenis_transaksi, masuk, keluar, stock, created_at, idtransaksi, idbarang)
    values('K', 0, new.jumlah, @v_stok_lalu - new.jumlah, now(), new.penjualan_idpenjualan, new.idbarang);

    select ifnull(sum(subtotal), 0) into @v_sub
    from detail_penjualan
    where penjualan_idpenjualan = new.penjualan_idpenjualan;

    select ifnull(ppn, 11) into @v_ppn from penjualan where idpenjualan = new.penjualan_idpenjualan;

    update penjualan
    set subtotal_nilai = @v_sub,
        total_nilai = fn_hitungppn(@v_sub, @v_ppn)
    where idpenjualan = new.penjualan_idpenjualan;
end$$

