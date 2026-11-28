package handler_test

import (
	"net/http/httptest"
	"strings"
	"testing"

	"github.com/gofiber/fiber/v3"

	"latihan-fiber-api/internal/handler"
	"latihan-fiber-api/internal/router"
)

func TestStatusEndpoint(t *testing.T) {
	app := fiber.New()
	router.Daftarkan(app)

	permintaan := httptest.NewRequest("GET", "/api/status", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}

	if respons.StatusCode != 200 {
		t.Errorf("status yang diharapkan 200, diperoleh %d", respons.StatusCode)
	}
}

func TestDetailMahasiswaIdBukanAngka(t *testing.T) {
	app := fiber.New()
	app.Get("/api/mahasiswa/:id", handler.DetailMahasiswa)

	permintaan := httptest.NewRequest("GET", "/api/mahasiswa/abc", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}

	if respons.StatusCode != 400 {
		t.Errorf("status yang diharapkan 400, diperoleh %d", respons.StatusCode)
	}
}

func TestDetailMatakuliahIdBukanAngka(t *testing.T) {
	app := fiber.New()
	app.Get("/api/matakuliah/:id", handler.DetailMatakuliah)

	permintaan := httptest.NewRequest("GET", "/api/matakuliah/abc", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}

	if respons.StatusCode != 400 {
		t.Errorf("status yang diharapkan 400, diperoleh %d", respons.StatusCode)
	}
}

func TestMahasiswaTanpaToken(t *testing.T) {
	app := fiber.New()
	router.Daftarkan(app)

	permintaan := httptest.NewRequest("GET", "/api/mahasiswa", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}

	if respons.StatusCode != 401 {
		t.Errorf("status yang diharapkan 401, diperoleh %d", respons.StatusCode)
	}
}

func TestLoginDenganDataTidakValid(t *testing.T) {
	app := fiber.New()
	app.Post("/api/auth/login", handler.Login)

	body := strings.NewReader(`{"email":"bukan-email","kata_sandi":""}`)
	permintaan := httptest.NewRequest("POST", "/api/auth/login", body)
	permintaan.Header.Set("Content-Type", "application/json")

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}

	if respons.StatusCode != 422 {
		t.Errorf("status yang diharapkan 422, diperoleh %d", respons.StatusCode)
	}
}

func TestEndpointTidakDikenal(t *testing.T) {
	app := fiber.New()

	permintaan := httptest.NewRequest("GET", "/api/tidak-ada", nil)

	respons, err := app.Test(permintaan)
	if err != nil {
		t.Fatal(err)
	}

	if respons.StatusCode != 404 {
		t.Errorf("status yang diharapkan 404, diperoleh %d", respons.StatusCode)
	}
}
