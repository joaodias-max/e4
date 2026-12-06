CREATE DATABASE IF NOT EXISTS associacao_jardim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE associacao_jardim;

CREATE TABLE IF NOT EXISTS moradores (
  id                    INT AUTO_INCREMENT PRIMARY KEY,
  nome_morador          VARCHAR(120) NOT NULL,
  cpf_morador           CHAR(11)     NOT NULL UNIQUE,
  data_nascimento       DATE         NOT NULL,
  telefone_morador      VARCHAR(20)  NOT NULL,
  email_morador         VARCHAR(120) NOT NULL,
  bloco_residencial     CHAR(1)      NOT NULL,
  numero_apartamento    VARCHAR(10)  NOT NULL,
  tempo_moradia         VARCHAR(20)  NOT NULL,
  situacao_moradia      VARCHAR(20)  NOT NULL,
  qtd_moradores         TINYINT      NOT NULL,
  interesse_assembleias TINYINT(1)   NOT NULL DEFAULT 0,
  interesse_eventos     TINYINT(1)   NOT NULL DEFAULT 0,
  interesse_diretoria   TINYINT(1)   NOT NULL DEFAULT 0,
  observacoes           TEXT         NULL,
  foto                  VARCHAR(255) NULL,
  criado_em             TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO moradores
 (nome_morador, cpf_morador, data_nascimento, telefone_morador, email_morador, bloco_residencial, numero_apartamento, tempo_moradia, situacao_moradia, qtd_moradores, interesse_assembleias, interesse_eventos, interesse_diretoria, observacoes) VALUES
 ('Maria da Silva',   '11111111111', '1985-03-12', '(27) 99999-1111', 'maria@exemplo.com',  'A', '101', 'mais_5_anos', 'proprietario', 4, 1, 1, 0, NULL),
 ('José Pereira',     '22222222222', '1978-11-03', '(27) 99999-2222', 'jose@exemplo.com',   'B', '202', '1_a_5_anos',  'inquilino',    2, 1, 0, 0, 'Prefere contato por WhatsApp.'),
 ('Ana Costa',        '33333333333', '1992-07-25', '(27) 99999-3333', 'ana@exemplo.com',    'C', '303', 'menos_1_ano', 'inquilino',    3, 0, 1, 0, NULL),
 ('Carlos Souza',     '44444444444', '1965-01-30', '(27) 99999-4444', 'carlos@exemplo.com', 'A', '104', 'mais_5_anos', 'proprietario', 5, 1, 1, 1, 'Ex-membro da diretoria.'),
 ('Fernanda Lima',    '55555555555', '2000-09-09', '(27) 99999-5555', 'fernanda@exemplo.com','D', '404', '1_a_5_anos', 'outro',        1, 0, 0, 0, NULL);
