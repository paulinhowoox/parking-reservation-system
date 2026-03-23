## Parking Reservation API

API REST para gerenciamento de reservas de vagas em estacionamentos urbanos.

## Sobre

Este projeto é um MVP (Minimum Viable Product) de uma API para:

- Cadastro de usuários e veículos
- Listagem de estacionamentos
- Reserva de vagas por período
- Controle de disponibilidade em tempo real
- Prevenção de conflitos de reserva

Focado em demonstrar boas práticas de arquitetura backend com Laravel.

## Funcionalidades

- Cadastro de usuários
- Gerenciamento de veículos
- Listagem de estacionamentos
- Reservas baseadas em horário
- Verificação de disponibilidade
- Controle de concorrência
- Prevenção de overbooking
- Bloqueio de reservas conflitantes por usuário

## Regras de Negócio

- Não permite reservas no passado
- Reserva deve ser feita com antecedência mínima (ex: 15 minutos)
- Usuário não pode ter duas reservas no mesmo horário
- Controle de vagas baseado em disponibilidade do estacionamento
- Status da reserva controlado via Enum

## Stack de Desenvolvimento

- PHP 8.2
- Backend Laravel Framework 12.
- Frontend Bootstrap 4.
- MySQL 8.0

## Pré-requisitos

- PHP >= 8.2
- Composer
- MySQL >= 5.7
- Laravel CLI (opcional)

## Instalação

- git clone https://github.com/seu-usuario/smart-parking-api.git
- cd smart-parking-api
- composer install
- cp .env.example .env
- php artisan key:generate

## Edite o .env

- DB_DATABASE=nome_do_banco
- DB_USERNAME=root
- DB_PASSWORD=senha

## Rodar migrations

- php artisan migrate

## Subir servidor

- php artisan serve

## API disponível em

- http://localhost:8000/api/v1

## Principais Endpoints

| Método | Endpoint                                |
| ------ | --------------------------------------- |
| POST   | /auth/login                             |
| GET    | /parking-lots                           |
| POST   | /parking-lots/{parkingLot}/reservations |
| GET    | /reservations                           |

## Arquitetura

O projeto segue uma abordagem baseada em:

- Service Layer
- DTOs para transporte de dados
- Form Requests para validação
- Enum para status de reserva
- Transações de banco de dados
- Controle de concorrência com lockForUpdate

## Objetivo
Este projeto foi desenvolvido com foco em:

- Portfólio backend
- Demonstração de boas práticas
- Base para evolução em produto real

## License

Este projeto é open-source sob a [licença MIT](https://opensource.org/licenses/MIT).
