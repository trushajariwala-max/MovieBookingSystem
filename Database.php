<?php
class Database_movie {
    private $host = 'localhost';
    private $db_name = 'movie_booking_db';
    private $db_user = 'root';
    private $db_pass = '';
    private $conn;

    // Constructor
    public function __construct() {
        $this->connect_db();
    }

    // Connect to Database
    public function connect_db() {
        $this->conn = new mysqli($this->host, $this->db_user, $this->db_pass, $this->db_name);
        
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    // Admin Login
    public function login($username, $password) {
        $username = $this->conn->real_escape_string($username);
        $password = $this->conn->real_escape_string($password);

        $query = "SELECT * FROM admin_login WHERE admin_username = '$username' AND admin_password = '$password'";
        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['admin_id'];
        }
        return false;
    }

    // Add Movie
    public function addMovie($movie_name, $genre, $language, $ticket_price) {
        $movie_name = $this->conn->real_escape_string($movie_name);
        $genre = $this->conn->real_escape_string($genre);
        $language = $this->conn->real_escape_string($language);
        $ticket_price = floatval($ticket_price);

        $query = "INSERT INTO movies (movie_name, genre, language, ticket_price) 
                  VALUES ('$movie_name', '$genre', '$language', $ticket_price)";

        if ($this->conn->query($query)) {
            return true;
        }
        return false;
    }

    // View All Movies
    public function viewMovie() {
        $query = "SELECT * FROM movies ORDER BY movie_id DESC";
        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            $movies = array();
            while ($row = $result->fetch_assoc()) {
                $movies[] = $row;
            }
            return $movies;
        }
        return false;
    }

    // Filter Movie by Name
    public function filterMovie($movie_name) {
        $movie_name = $this->conn->real_escape_string($movie_name);
        $query = "SELECT * FROM movies WHERE movie_name LIKE '%$movie_name%' ORDER BY movie_id DESC";
        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            $movies = array();
            while ($row = $result->fetch_assoc()) {
                $movies[] = $row;
            }
            return $movies;
        }
        return false;
    }

    // Get Single Movie by ID
    public function getMovieById($movie_id) {
        $movie_id = intval($movie_id);
        $query = "SELECT * FROM movies WHERE movie_id = $movie_id";
        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return false;
    }

    // Update Movie
    public function updateMovie($movie_id, $movie_name, $genre, $language, $ticket_price) {
        $movie_id = intval($movie_id);
        $movie_name = $this->conn->real_escape_string($movie_name);
        $genre = $this->conn->real_escape_string($genre);
        $language = $this->conn->real_escape_string($language);
        $ticket_price = floatval($ticket_price);

        $query = "UPDATE movies SET movie_name='$movie_name', genre='$genre', 
                  language='$language', ticket_price=$ticket_price WHERE movie_id=$movie_id";

        if ($this->conn->query($query)) {
            return true;
        }
        return false;
    }

    // Delete Movie
    public function deleteMovie($movie_id) {
        $movie_id = intval($movie_id);
        
        // Delete related bookings first
        $deleteBookings = "DELETE FROM bookings WHERE movie_id = $movie_id";
        $this->conn->query($deleteBookings);

        // Then delete movie
        $query = "DELETE FROM movies WHERE movie_id = $movie_id";

        if ($this->conn->query($query)) {
            return true;
        }
        return false;
    }

    // Book Ticket
    public function bookTicket($customer_name, $movie_id, $seats, $booking_date) {
        $customer_name = $this->conn->real_escape_string($customer_name);
        $movie_id = intval($movie_id);
        $seats = intval($seats);
        $booking_date = $this->conn->real_escape_string($booking_date);

        $query = "INSERT INTO bookings (customer_name, movie_id, seats, booking_date) 
                  VALUES ('$customer_name', $movie_id, $seats, '$booking_date')";

        if ($this->conn->query($query)) {
            return true;
        }
        return false;
    }

    // View All Bookings with Total Amount
    public function viewBooking() {
        $query = "SELECT b.booking_id, b.customer_name, m.movie_name, m.ticket_price, 
                  b.seats, (m.ticket_price * b.seats) as total_amount, b.booking_date 
                  FROM bookings b 
                  JOIN movies m ON b.movie_id = m.movie_id 
                  ORDER BY b.booking_id DESC";

        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            $bookings = array();
            while ($row = $result->fetch_assoc()) {
                $bookings[] = $row;
            }
            return $bookings;
        }
        return false;
    }

    // Get Booking by ID
    public function getBookingById($booking_id) {
        $booking_id = intval($booking_id);
        $query = "SELECT b.booking_id, b.customer_name, m.movie_name, m.ticket_price, 
                  b.seats, (m.ticket_price * b.seats) as total_amount, b.booking_date 
                  FROM bookings b 
                  JOIN movies m ON b.movie_id = m.movie_id 
                  WHERE b.booking_id = $booking_id";

        $result = $this->conn->query($query);

        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return false;
    }

    // Delete Booking
    public function deleteBooking($booking_id) {
        $booking_id = intval($booking_id);
        $query = "DELETE FROM bookings WHERE booking_id = $booking_id";

        if ($this->conn->query($query)) {
            return true;
        }
        return false;
    }

    // Close Connection
    public function __destruct() {
        $this->conn->close();
    }
}
?>
