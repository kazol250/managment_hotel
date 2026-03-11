<template>
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10 col-xl-12">
        <div class="card mb-4 shadow-sm">
          <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center py-3">
            <div>
              <h5 class="card-title mb-0">Room Booking History</h5>
            </div>
          </div>

          <div class="card-body">
            <!-- Top controls -->
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
              <div class="d-flex align-items-center gap-2">
                <label class="small text-muted mb-0">Rows:</label>
                <select
                  class="form-select form-select-sm"
                  style="width: 90px"
                  v-model.number="perPage"
                >
                  <option :value="5">5</option>
                  <option :value="10">10</option>
                  <option :value="20">20</option>
                  <option :value="50">50</option>
                </select>
              </div>

              <div class="d-flex gap-2 align-items-center">
                <input
                  type="text"
                  class="form-control form-control-sm"
                  style="width: 240px"
                  placeholder="Search room / floor..."
                  v-model="search"
                  @keyup.enter="fetchRooms(1)"
                />
              </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th style="width: 70px">Sl</th>
                    <th style="width: 130px">Image</th>
                    <th style="width: 130px">Name</th>
                    <th style="width: 180px">Floor</th>
                    <th style="width: 180px">Rooms</th>
                    <th style="width: 180px">Booking Date & Time</th>
                    <th style="width: 140px">Check In</th>
                    <th style="width: 140px">Check Out</th>
                    <th style="width: 180px">Email</th>
                    <th style="width: 120px">NID</th>
                    <th style="width: 140px">Phone</th>
                    <th style="width: 140px">Total Amount</th>
                    <th style="width: 120px">Division</th>
                    <th style="width: 120px">District</th>
                    <th style="width: 120px">Thana</th>
                  </tr>
                </thead>
                <tbody v-if="rooms.length">
                  <tr v-for="(r, idx) in rooms" :key="r.group_key">
                    <td>{{ from + idx + 1 }}</td>

                    <td>
                      <img
                        v-if="r.image"
                        :src="imageSrc(r.image)"
                        class="img-thumb"
                        alt="booking"
                      />
                      <span v-else class="text-muted small">No image</span>
                    </td>

                    <td>
                      <div class="fw-semibold">{{ r.full_name || "-" }}</div>
                    </td>

                    <td>
                      <div class="fw-semibold">{{ r.floor_name || "-" }}</div>
                    </td>

                    <td>
                      <div class="d-flex flex-wrap gap-1">
                        <span
                          v-for="room in roomList(r.room_numbers)"
                          :key="room"
                          class="room-badge"
                        >
                          {{ room }}
                        </span>
                      </div>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ formatDateTime(r.created_at) }}</span>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ formatDate(r.check_in) }}</span>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ formatDate(r.check_out) }}</span>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ r.email || "-" }}</span>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ r.nid || "-" }}</span>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ r.phone || "-" }}</span>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ formatMoney(r.total_amount) }}</span>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ r.division_name || "-" }}</span>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ r.district_name || "-" }}</span>
                    </td>

                    <td>
                      <span class="fw-semibold">{{ r.thana_name || "-" }}</span>
                    </td>
                  </tr>
                </tbody>

                <tbody v-else>
                  <tr>
                    <td colspan="15" class="text-center py-4 text-muted">
                      <span v-if="loading">
                        <i class="fa fa-spinner fa-spin me-2"></i>Loading...
                      </span>
                      <span v-else>No booking history found</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
              <div class="small text-muted">
                Total Raw Rows: {{ total }} | Page: {{ currentPage }} / {{ totalPages }}
              </div>

              <div class="d-flex align-items-center gap-2">
                <button
                  class="btn btn-sm btn-secondary"
                  :disabled="currentPage <= 1 || loading"
                  @click="fetchRooms(currentPage - 1)"
                >
                  Previous
                </button>

                <button
                  class="btn btn-sm btn-secondary"
                  :disabled="currentPage >= totalPages || loading"
                  @click="fetchRooms(currentPage + 1)"
                >
                  Next
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import Toastify from "toastify-js";
import "toastify-js/src/toastify.css";

export default {
  name: "RoomBookingHistoryList",

  data() {
    return {
      url: this.$store?.state?.url || "/",
      rooms: [],
      loading: false,
      search: "",
      perPage: 10,
      currentPage: 1,
      totalPages: 1,
      total: 0,
      from: 0,
      _t: null,
    };
  },

  computed: {
    groupedRooms() {
      const grouped = {};

      for (const item of this.rooms) {
        const floorName = item.floor?.name || item.floor_name || "-";

        const key = [
          item.id,
          floorName,
          item.full_name || "",
          item.phone || "",
          item.email || "",
          item.check_in || "",
          item.check_out || "",
          item.created_at || ""
        ].join("|");

        if (!grouped[key]) {
          grouped[key] = {
            group_key: key,
            image: item.image || "",
            full_name: item.full_name || "-",
            floor_name: floorName,
            room_numbers: [],
            created_at: item.created_at || "",
            check_in: item.check_in || "",
            check_out: item.check_out || "",
            email: item.email || "-",
            nid: item.nid || "-",
            phone: item.phone || "-",
            total_amount: 0,
            division_name: item.division?.name || item.division_name || "-",
            district_name: item.district?.name || item.district_name || "-",
            thana_name: item.thana?.name || item.thana_name || "-",
          };
        }
        const roomNo = item.room?.room_no || item.room_number || "";
        if (roomNo && !grouped[key].room_numbers.includes(roomNo)) {
          grouped[key].room_numbers.push(String(roomNo));
        }
        grouped[key].total_amount += Number(item.payment_amount || item.total_amount || 0);
      }
      return Object.values(grouped).map(group => {
        group.room_numbers = group.room_numbers
          .sort((a, b) => {
            const na = parseInt(a, 10);
            const nb = parseInt(b, 10);
            if (isNaN(na) || isNaN(nb)) return String(a).localeCompare(String(b));
            return na - nb;
          })
          .join(", ");

        return group;
      });
    }
  },

  mounted() {
    this.fetchRooms(1);
  },

  watch: {
    search() {
      clearTimeout(this._t);
      this._t = setTimeout(() => this.fetchRooms(1), 300);
    },
    perPage() {
      this.fetchRooms(1);
    },
  },

  beforeUnmount() {
    clearTimeout(this._t);
  },

  methods: {
    toast(text, type = "success") {
      const bg =
        type === "success"
          ? "linear-gradient(to right, #00b09b, #96c93d)"
          : type === "warning"
          ? "linear-gradient(to right, #f59e0b, #fbbf24)"
          : "linear-gradient(to right, #ff5f6d, #ffc371)";

      Toastify({
        text: text || (type === "success" ? "Done ✅" : "Something went wrong"),
        duration: 2500,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: bg,
      }).showToast();
    },

    endpoint(path) {
      return this.url.replace(/\/?$/, "/") + path.replace(/^\//, "");
    },

    imageSrc(path) {
      if (!path) return "";

      if (path.startsWith("http://") || path.startsWith("https://")) {
        return path;
      }

      const base = this.url.replace(/\/$/, "");
      return `${base}/bookingsimage/${path}`;
    },


     roomList(roomNumbers) {
    if (!roomNumbers) return [];
    return String(roomNumbers)
      .split(",")
      .map(r => r.trim())
      .filter(Boolean);
  },

  formatMoney(value) {
    return Number(value || 0).toLocaleString("en-US", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  },

  formatDate(value) {
    if (!value) return "-";

    const d = new Date(value);
    if (isNaN(d.getTime())) return value;

    return d.toLocaleDateString("en-GB", {
      day: "2-digit",
      month: "2-digit",
      year: "numeric",
    });
  },

formatDateTime(value) {
  if (!value) return "-";

  const d = new Date(value);
  if (isNaN(d.getTime())) return value;

  return d.toLocaleString("en-GB", {
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
    hour12: true,
  });
},

  async fetchRooms(page = 1) {
    this.loading = true;
    try {
      const res = await axios.get(this.endpoint("today-get-room-booking"), {
        params: {
          page,
          per_page: this.perPage,
          search: this.search,
        },
      });

      this.rooms = res.data.data || [];
      this.currentPage = res.data.current_page || 1;
      this.totalPages = res.data.last_page || 1;
      this.total = res.data.total || 0;
      this.from = res.data.from ? res.data.from - 1 : 0;
    } catch (e) {
      console.error(e);
      this.toast("Failed to load booking history", "error");
    } finally {
      this.loading = false;
    }
  },

  },
};
</script>

<style scoped>
.img-thumb {
  width: 90px;
  height: 60px;
  object-fit: cover;
  border-radius: 10px;
  border: 1px solid #e5e7eb;
  background: #fff;
}

.xmask {
  position: fixed;
  inset: 0;
  z-index: 20000;
  background: rgba(0, 0, 0, 0.55);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  overflow-y: auto;
}

.xwrap {
  width: 100%;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

.xbox {
  width: min(94vw, 980px);
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 18px 55px rgba(0, 0, 0, 0.25);
  border: 1px solid rgba(0, 0, 0, 0.06);
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.xbox.xsmall {
  width: min(94vw, 520px);
}

.xhead {
  padding: 14px 16px;
  border-bottom: 1px solid #eef2f7;
  background: #fff;
}

.xbody {
  padding: 16px;
  max-height: calc(100vh - 190px);
  overflow: auto;
}

.xfoot {
  padding: 12px 16px;
  border-top: 1px solid #eef2f7;
  background: #fff;
}

.preview-box {
  width: 100%;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
}

.preview-box img {
  width: 100%;
  height: 170px;
  object-fit: cover;
  display: block;
}

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.18s ease;
}

.slide-fade-enter-from,
.slide-fade-leave-to {
  opacity: 0;
  transform: translateY(10px) scale(0.98);
}

.xbox {
  border-radius: 12px;
  max-width: 850px;
  background: #fff;
}

.image-preview-container {
  background: #f8f9fa;
  min-height: 180px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.image-hover-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.25);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: 0.3s;
}

.image-preview-container:hover .image-hover-overlay {
  opacity: 1;
}

.form-control,
.form-select {
  border-radius: 8px;
  padding: 0.6rem 0.75rem;
  border: 1px solid #dce0e4;
}

.form-control:focus,
.form-select:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
}

.custom-scrollbar::-webkit-scrollbar {
  width: 5px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #ddd;
  border-radius: 10px;
}

.room-badge {
  background: #000;
  color: #ff3b3b;
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid #444;
}
</style>