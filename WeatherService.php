<?php
use GuzzleHttp\Client;
class WeatherService
{
    // Implementation for weather service
    private Client $client; /* Declara una propiedad de la clase de tipo Client, que es la clase de Guzzle.
// Sirve Para no tener que crear un objeto Client nuevo cada vez que hagas una petición. 
// Lo creas una sola vez en el constructor y lo reutilizas en todos los métodos */
    private string $apiKey = "c99588eb0db78e798422a1badc97e629";
    private string $apiURL = "https://api.openweathermap.org/data/2.5/weather"; // Es la dirección del servidor al que le pido los datos del clima.
    public function __construct()
    {
        $this->client = new Client([
            'verify' => false
        ]);
    } // Se crea una vez y se reutiliza; cambia cada vez que cambiamos los parámetros de la petición, como la ciudad, pero no el cliente en sí.

    public function getWeather(string $city): array // El método getWeather recibe el nombre de una ciudad como parámetro y devuelve un array con la información del clima para esa ciudad.
    {
        try {
            $response = $this->client->request('GET', $this->apiURL, [
                'query' => [
                    'q' => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric'
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $datos = json_decode($response->getBody(), true);

                return [
                    'La ciudad es:' => $datos['name'],
                    'El país es:' => $datos['sys']['country'],
                    'La temperatura es:' => $datos['main']['temp'] . "°C",
                    'La sensación de temperatura es:' => $datos['main']['feels_like'] . "°C",
                    'El porcentaje de humedad es:' => $datos['main']['humidity'] . "%",
                    'El cielo está:' => match ($datos['weather'][0]['description']) {
                        'clear sky' => 'Cielo despejado',
                        'few clouds' => 'Pocas nubes',
                        'scattered clouds' => 'Nubes dispersas',
                        'broken clouds' => 'Nubes fragmentadas',
                        'overcast clouds' => 'Nublado',
                        'light rain' => 'Lluvia ligera',
                        'moderate rain' => 'Lluvia moderada',
                        'heavy rain' => 'Lluvia intensa',
                        'thunderstorm' => 'Tormenta',
                        'snow' => 'Nieve',
                        'mist' => 'Niebla',
                    },
                    'La velocidad del viento es:' => $datos['wind']['speed'] . " m/s",
                ];
            } else {
                throw new Exception("Error fetching weather data: " . $response->getReasonPhrase());
            }

        } catch (Exception $e) {
            error_log($e->getMessage());
            return [];
        }
    }
}
