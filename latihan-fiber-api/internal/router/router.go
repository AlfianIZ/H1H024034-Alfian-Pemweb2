package router

import (
	"time"

	"github.com/gofiber/fiber/v3"
	"github.com/gofiber/fiber/v3/middleware/limiter"

	"latihan-fiber-api/internal/handler"
	"latihan-fiber-api/internal/middleware"
)

func Daftarkan(app *fiber.App) {
	api := app.Group("/api")

	api.Get("/status", batasPermintaan(120), func(c fiber.Ctx) error {
		return c.JSON(fiber.Map{
			"sukses": true,
			"pesan":  "API Fiber aktif",
		})
	})

	api.Post("/auth/registrasi", batasPermintaan(5), handler.Registrasi)
	api.Post("/auth/login", batasPermintaan(5), handler.Login)

	terlindungi := api.Group("", middleware.Autentikasi())

	terlindungi.Get("/auth/profil", handler.Profil)
	terlindungi.Post("/auth/segarkan", handler.Segarkan)
	terlindungi.Post("/auth/logout", handler.Logout)

	mahasiswa := terlindungi.Group("/mahasiswa")

	mahasiswa.Get("/", handler.DaftarMahasiswa)
	mahasiswa.Get("/:id", handler.DetailMahasiswa)

	mahasiswa.Post("/", handler.BuatMahasiswa, middleware.HanyaPeran("admin", "dosen"))
	mahasiswa.Put("/:id", handler.PerbaruiMahasiswa, middleware.HanyaPeran("admin", "dosen"))
	mahasiswa.Delete("/:id", handler.HapusMahasiswa, middleware.HanyaPeran("admin"))
	mahasiswa.Post("/:id/pulihkan", handler.PulihkanMahasiswa, middleware.HanyaPeran("admin"))

	// Matakuliah CRUD
	matakuliah := terlindungi.Group("/matakuliah")
	matakuliah.Get("/", handler.DaftarMatakuliah)
	matakuliah.Post("/", handler.BuatMatakuliah, middleware.HanyaPeran("admin", "dosen"))
	matakuliah.Get("/:id", handler.DetailMatakuliah)
	matakuliah.Put("/:id", handler.PerbaruiMatakuliah, middleware.HanyaPeran("admin", "dosen"))
	matakuliah.Delete("/:id", handler.HapusMatakuliah, middleware.HanyaPeran("admin"))

	// Program Studi
	api.Get("/program-studi", handler.DaftarProgramStudi)
}

// batasPermintaan membuat pembatas laju per IP dengan jendela satu menit.
func batasPermintaan(maks int) fiber.Handler {
	return limiter.New(limiter.Config{
		Max:          maks,
		Expiration:   time.Minute,
		KeyGenerator: kunciPembatas,
		LimitReached: func(c fiber.Ctx) error {
			return c.Status(fiber.StatusTooManyRequests).JSON(fiber.Map{
				"sukses": false,
				"pesan":  "Terlalu banyak permintaan, coba lagi nanti",
			})
		},
	})
}

// kunciPembatas memakai IP klien asli yang diteruskan reverse proxy.
// Di produksi, Fiber hanya mendengarkan 127.0.0.1 sehingga header ini
// tidak dapat dikirim langsung oleh pengguna.
func kunciPembatas(c fiber.Ctx) string {
	if ip := c.Get("CF-Connecting-IP"); ip != "" {
		return ip
	}

	if ip := c.Get("X-Real-IP"); ip != "" {
		return ip
	}

	return c.IP()
}
