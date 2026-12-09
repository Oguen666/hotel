require "uri"
require "json"
require "net/http"

url = URI("http://localhost:8080/api/hotel")

http = Net::HTTP.new(url.host, url.port)
request = Net::HTTP::Post.new(url)
request["Content-Type"] = "application/json"
request.body = JSON.dump({
  "nombre" => "Ana Lopez (Ruby)",
  "correo" => "ana.ruby@correo.com",
  "habitacion" => "Ejecutiva",
  "fecha_entrada" => "2026-12-22"
})

response = http.request(request)
puts "=== POST /api/hotel desde Ruby ==="
puts response.read_body
