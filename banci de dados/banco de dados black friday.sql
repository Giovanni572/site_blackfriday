
-- TELA DA BLACKFRIDAY
Use dsnoite ;

CREATE TABLE dsnoite.tb_black_friday (
    codigo VARCHAR(30) PRIMARY KEY,
    dt_inicio datetime,
    dt_fim datetime
);
insert into dsnoite.tb_black_friday (codigo,dt_inicio, dt_fim) values('67346','2025-11-25 20:00:00','2025-11-26 20:00:00');

update dsnoite.tb_black_friday set dt_inicio = '2025-12-25 20:00:00', dt_fim = '2025-9-25 20:00:00' where codigo = '67346';

insert into dsnoite.tb_black_friday (codigo,dt_inicio, dt_fim) values('66','','');

select * from dsnoite.tb_black_friday;

insert into dsnoite.tb_black_friday (codigo,dt_inicio, dt_fim) values('66','2025-11-25T20:19','2025-11-25T20:19');


where dt_inicio <= now() and dt_fim >= now()