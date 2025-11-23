
## Requirements
- Docker
- Docker Compose
- cURL or any API testing tool (e.g., Postman)


## How to run

1. Build docker image for the application and run with compose:

```bash
docker build -t sym-app . 
docker-compose up -d
```

2. Set up database migrations:

```bash
chmod +x setup_db_migrations.sh
./setup_db_migrations.sh
```
The API is now accessible at `http://localhost:8080/api`


## Endpoints

### Channel

```text
channel: {
  id: int,
  name: string,
}
```

- `GET /v1/channels` - Retrieve a list of channels
- `POST /v1/channels` - Create a new channel
- `DELETE /v1/channels/{id}` - Delete a channel by ID

### Program

```text
program: {
  id: int,  
  name: string,
  start: dateTime,    
  end: dateTime, 
  channel: channel.id
}
```
- `GET /v1/programs` - Retrieve a list of programs
- `GET /v1/programs/channel/{channel}` - Retrieve a program by channel
- `POST /v1/programs` - Create a new program
- `DELETE /v1/programs/{id}` - Delete a program by ID


## Usage: 
Here are some example cURL commands to interact with the API:
- Create a new channel:
```bash
curl -X POST http://localhost:8080/api/v1/channels \
  -H "Content-Type: application/json" \
  -d '{"name": "NEP 1"}' 
```
- Create a new program:
```bash
curl -X POST http://localhost:8080/api/v1/programs \
  -H "Content-Type: application/json" \
  -d '{
  "name": "Sample Program",
  "start": "2024-06-10T10:00:00Z",
  "end": "2024-06-10T11:00:00Z",
  "channel": 1
  }'
```


