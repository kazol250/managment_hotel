<template>
  <Teleport to="body">
    <transition name="slide-fade">
      <div v-if="show" class="xmask" @click.self="emitClose">
        <div class="xwrap">
          <div class="xbox shadow-lg border-0" role="dialog" aria-modal="true">
            <div class="xhead d-flex justify-content-between align-items-center bg-light px-4 py-3 border-bottom">
              <div>
                <h5 class="mb-0 fw-bold text-dark">Create New Room</h5>
              </div>
              <button type="button" class="btn btn-sm btn-light border" @click="emitClose">
                <i class="fa fa-times"></i>
              </button>
            </div>

            <form @submit.prevent="submit">
              <div class="xbody p-4 custom-scrollbar">
                <div class="row g-4">
                  
                  <div class="col-12 col-lg-6">
              
                    <div class="mb-3">
                      <label class="form-label fw-semibold">Floor Select <code class="req">*</code></label>
                      <select class="form-select border-2-focus" v-model.number="form.floor_id" required>
                        <option value="">Select Floor</option>
                        <option v-for="f in floors" :key="f.id" :value="f.id">{{ f.name }}</option>
                      </select>
                      <small v-if="errors.floor_id" class="text-danger small">{{ errors.floor_id }}</small>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fw-semibold">Room Select <code class="req">*</code></label>
                      <select class="form-select border-2-focus" v-model.number="form.room_id" :disabled="!form.floor_id" required>
                        <option value="">Select Room</option>
                        <option v-for="r in rooms" :key="r.id" :value="r.id">Room {{ r.room_no }}</option>
                      </select>
                      <small class="text-muted small mt-1 d-block" v-if="form.floor_id && rooms.length === 0">
                        <i class="fa fa-info-circle me-1"></i> No available rooms for this floor.
                      </small>
                    </div>

                    <div class="row g-3">
                      <div class="col-6">
                        <label class="form-label fw-semibold">Price <code class="req">*</code></label>
                        <div class="input-group">
                          <span class="input-group-text">$</span>
                          <input type="number" class="form-control" v-model.number="form.price" min="0" required />
                        </div>
                      </div>
                      <div class="col-6">
                        <label class="form-label fw-semibold">Room Size <code class="req">*</code></label>
                        <input type="text" class="form-control" v-model.trim="form.room_size" placeholder="e.g. 12x14" required />
                      </div>
                    </div>

                    <div class="mt-3">
                      <label class="form-label fw-semibold">Max People <code class="req">*</code></label>
                      <input type="number" class="form-control" v-model.number="form.max_people" min="1" required />
                    </div>

                    <div class="mt-3 p-3 bg-light-subtle rounded border border-dashed">
                      <label class="form-label fw-semibold d-block">Breakfast Included?</label>
                      <div class="d-flex gap-4 mt-1">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" v-model="form.breakfast" value="yes" id="bfYes" required>
                          <label class="form-check-label" for="bfYes">Yes</label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" v-model="form.breakfast" value="no" id="bfNo">
                          <label class="form-check-label" for="bfNo">No</label>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 col-lg-6">
                

                 <div class="mb-4">
                    <label class="form-label fw-semibold">Room Image <code class="req">*</code></label>
                    <div class="image-upload-wrapper border rounded overflow-hidden shadow-sm position-relative">
                      
                      <template v-if="preview">
                        <img :src="preview" class="img-fluid w-100 object-fit-cover" style="height: 180px;" />
                        <div class="upload-overlay">
                          <input type="file" id="roomUpload" class="d-none" accept="image/*" @change="onImageChange" />
                          <label for="roomUpload" class="btn btn-sm btn-light shadow-sm">
                            <i class="fa fa-camera me-1"></i> Change Photo
                          </label>
                        </div>
                      </template>

                      <template v-else>
                        <input type="file" id="roomUpload" class="d-none" accept="image/*" @change="onImageChange" required />
                        <label for="roomUpload" class="upload-placeholder-content w-100 d-flex flex-column align-items-center justify-content-center cursor-pointer">
                          <div class="icon-circle mb-2">
                             <i class="fa fa-cloud-upload-alt text-primary fs-4"></i>
                          </div>
                          <span class="fw-bold text-dark">Upload Photo</span>
                          <small class="text-muted">Click to browse your files</small>
                        </label>
                      </template>
                      
                    </div>
                    <small v-if="errors.image" class="text-danger small d-block mt-1">{{ errors.image }}</small>
                  </div>

                    <div class="row g-3">
                      <div class="col-6">
                        <label class="form-label small fw-bold text-uppercase text-muted">Attached Bathroom </label>
                        <select class="form-select border-2-focus" v-model="form.attached_bathroom" required>
                          <option value="">Select</option>
                          <option value="yes">Yes</option>
                          <option value="no">No</option>
                        </select>
                      </div>
                      <div class="col-6">
                        <label class="form-label small fw-bold text-uppercase text-muted">AC Status</label>
                        <select class="form-select border-2-focus" v-model.number="form.acstatus" required>
                          <option value="">Select</option>
                          <option :value="1">AC Room</option>
                          <option :value="2">Non AC</option>
                        </select>
                      </div>
                      <div class="col-6">
                        <label class="form-label small fw-bold text-uppercase text-muted">Windows</label>
                        <select class="form-select border-2-focus" v-model="form.windows" required>
                          <option value="">Select</option>
                          <option value="yes">Yes</option>
                          <option value="no">No</option>
                        </select>
                      </div>
                      <div class="col-6">
                        <label class="form-label small fw-bold text-uppercase text-muted">Room Type</label>
                        <select class="form-select border-2-focus" v-model="form.room_type" required>
                          <option value="">Select</option>
                          <option value="Singel">Singel</option>
                          <option value="Doubel">Doubel</option>
                        </select>
                      </div>
                      <div class="col-12">
                        <label class="form-label small fw-bold text-uppercase text-muted">Balcony</label>
                        <select class="form-select border-2-focus" v-model="form.balcony" required>
                          <option value="">Select</option>
                          <option value="yes">Yes</option>
                          <option value="no">No</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="xfoot px-4 py-3 bg-light border-top d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-outline-dark px-4" @click="emitClose">Cancel</button>
                <button type="submit" class="btn btn-success px-4 d-flex align-items-center" :disabled="saving">
                  <span v-if="saving" class="spinner-border spinner-border-sm me-2"></span>
                  <span>{{ saving ? 'Saving...' : 'Submit Room' }}</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </transition>
  </Teleport>
</template>

<script>
import axios from "axios";
import Toastify from "toastify-js";
import "toastify-js/src/toastify.css";

export default {
  name: "RoomCreateModal",
  props: {
    show: { type: Boolean, default: false },
    baseUrl: { type: String, default: "/" },
  },
  emits: ["close", "created"],
  data() {
    return {
      floors: [],
      rooms: [],
      form: this.emptyForm(),
      preview: "",
      saving: false,
      errors: {},
    };
  },

  watch: {
  show(v) {
    document.body.style.overflow = v ? "hidden" : "";
    if (v) {
      this.resetForm();
      this.loadFloors();
    }
  },

  "form.floor_id"(v) {
    this.form.room_id = "";
    this.rooms = [];
    if (v) this.loadRoomsByFloor(v);
  },

  "form.acstatus"(v) {
    if (v === 1) {
      this.form.ac_status = "Ac";
    } else if (v === 2) {
      this.form.ac_status = "Non Ac";
    } else {
      this.form.ac_status = "";
    }
  },
},



  beforeUnmount() {
    document.body.style.overflow = "";
    if (this.preview) URL.revokeObjectURL(this.preview);
  },

  methods: {
    emptyForm() {
      return {
        floor_id: "",
        room_id: "",
        price: "",
        room_size: "",
        max_people: "",
        breakfast: "",
        attached_bathroom: "",
        room_type: "",
        ac_status: "",
        windows: "",
        balcony: "",
        acstatus: "", 
        image: null,
      };
    },

    resetForm() {
      this.errors = {};
      this.rooms = [];
      this.form = this.emptyForm();
      if (this.preview) URL.revokeObjectURL(this.preview);
      this.preview = "";
    },

    endpoint(path) {
      return this.baseUrl.replace(/\/?$/, "/") + path.replace(/^\//, "");
    },

    toast(text, type = "success") {
      const bg =
        type === "success"
          ? "linear-gradient(to right, #00b09b, #96c93d)"
          : type === "warning"
          ? "linear-gradient(to right, #f59e0b, #fbbf24)"
          : "linear-gradient(to right, #ff5f6d, #ffc371)";

      Toastify({
        text: text || (type === "success" ? "Done ✅" : "Something went wrong ❌"),
        duration: 2500,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: bg,
      }).showToast();
    },

    emitClose() {
      this.$emit("close");
    },

    async loadFloors() {
      try {
        const res = await axios.get(this.endpoint("floors/all"));
        this.floors = res.data.data || [];
      } catch (e) {
        this.toast("Failed to load floors", "error");
      }
    },

    async loadRoomsByFloor(floorId) {
      try {
        const res = await axios.get(this.endpoint(`rooms/by-floor/${floorId}`));
        this.rooms = res.data.data || []; // ✅ API already returns only status NULL
      } catch (e) {
        this.toast("Failed to load rooms", "error");
      }
    },

    onImageChange(e) {
      const file = e.target?.files?.[0] || null;
      this.form.image = file;
      this.errors.image = null;

      if (this.preview) URL.revokeObjectURL(this.preview);
      this.preview = file ? URL.createObjectURL(file) : "";
    },

    validate() {
      this.errors = {};

      if (!this.form.floor_id) this.errors.floor_id = "Floor is required";
      if (!this.form.room_id) this.errors.room_id = "Room is required";
      if (this.form.price === "" || this.form.price === null) this.errors.price = "Price is required";
      if (!this.form.room_size) this.errors.room_size = "Room size is required";
      if (!this.form.max_people) this.errors.max_people = "Max people is required";
      if (!this.form.breakfast) this.errors.breakfast = "Breakfast is required";
      if (!this.form.attached_bathroom) this.errors.attached_bathroom = "Attached bathroom is required";
      if (!this.form.room_type) this.errors.room_type = "room_type is required";
      if (!this.form.ac_status) this.errors.ac_status = "Room type is required";
      if (!this.form.windows) this.errors.windows = "Windows is required";
      if (!this.form.balcony) this.errors.balcony = "Balcony is required";
      if (!this.form.image) this.errors.image = "Image is required";
      if (!this.form.acstatus) this.errors.acstatus = "Room type is required";


      return Object.keys(this.errors).length === 0;
    },

    async submit() {
      if (!this.validate()) {
        this.toast("Please check required fields", "warning");
        return;
      }

      this.saving = true;
      try {
        const fd = new FormData();
        fd.append("floor_id", this.form.floor_id);
        fd.append("room_id", this.form.room_id);
        fd.append("price", this.form.price);
        fd.append("room_size", this.form.room_size);
        fd.append("max_people", this.form.max_people);
        fd.append("breakfast", this.form.breakfast);
        fd.append("attached_bathroom", this.form.attached_bathroom);
        fd.append("room_type", this.form.room_type);
        fd.append("ac_status", this.form.ac_status);
        fd.append("windows", this.form.windows);
        fd.append("balcony", this.form.balcony);
        fd.append("image", this.form.image);

        fd.append("acstatus", this.form.acstatus);



        const res = await axios.post(this.endpoint("room-store"), fd, {
          headers: { "Content-Type": "multipart/form-data" },
        });

        this.toast(res.data?.message || "Saved ✅", "success");
        this.$emit("created"); // parent refresh list
        this.emitClose();
      } catch (e) {
        const data = e?.response?.data;

        if (e?.response?.status === 422 && data?.errors) {
          Object.keys(data.errors).forEach((k) => {
            this.errors[k] = Array.isArray(data.errors[k]) ? data.errors[k][0] : data.errors[k];
          });
          this.toast(data?.message || "Validation error", "error");
        } else {
          this.toast(data?.message || "Save failed", "error");
        }
      } finally {
        this.saving = false;
      }
    },
  },
};
</script>

<style scoped>
/* Modal Container */
.xbox {
  width: min(96vw, 880px);
  background: #fff;
  border-radius: 16px;
  display: flex;
  flex-direction: column;
}

/* Scrollbar Styling */
.custom-scrollbar {
  max-height: calc(100vh - 200px);
  overflow-y: auto;
}
.custom-scrollbar::-webkit-scrollbar {
  width: 5px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #e0e0e0;
  border-radius: 10px;
}

/* Section Styling */
.bg-label-primary { background-color: #e7e7ff; color: #696cff; padding: 6px 12px; }
.bg-label-success { background-color: #e8fadf; color: #71dd37; padding: 6px 12px; }

/* Professional Image Upload Area */
.image-upload-wrapper {
  background: #fcfcfd;
  min-height: 180px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.upload-overlay {
  position: absolute;
  top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
}
.image-upload-wrapper:hover .upload-overlay {
  opacity: 1;
}

/* Input Focus & Borders */
.form-control, .form-select {
  border-radius: 8px;
  border: 1px solid #dce0e4;
  padding: 0.6rem 0.75rem;
}
.border-2-focus:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.08);
}
.border-dashed { border-style: dashed !important; }
.bg-light-subtle { background-color: #f8f9fa !important; }

/* Rest of your existing modal CSS for positioning */
.xmask {
  position: fixed; inset: 0; z-index: 30000;
  background: rgba(0,0,0,.55);
  display: flex; align-items: center; justify-content: center; padding: 16px;
}
.xwrap { width: 100%; min-height: 100vh; display:flex; align-items:center; justify-content:center; }
.req { color: #dc3545; }

/* Transitions */
.slide-fade-enter-active, .slide-fade-leave-active { transition: all .2s ease; }
.slide-fade-enter-from, .slide-fade-leave-to {
  opacity: 0; transform: translateY(15px);
}

/* Placeholder Design */
.image-upload-wrapper {
  background: #f8f9fb; /* Light gray background */
  min-height: 180px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 2px dashed #dce0e4 !important; /* Professional dashed border */
  transition: all 0.3s ease;
}

.image-upload-wrapper:hover {
  background: #f1f4f9;
  border-color: #696cff !important;
}

.upload-placeholder-content {
  height: 180px;
  cursor: pointer;
}

/* Icon design inside the box */
.icon-circle {
  width: 50px;
  height: 50px;
  background: #e7e7ff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.2s ease;
}

.upload-placeholder-content:hover .icon-circle {
  transform: translateY(-5px);
}

/* Photo select hoye gele overlay */
.upload-overlay {
  position: absolute;
  top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.image-upload-wrapper:hover .upload-overlay {
  opacity: 1;
}

.cursor-pointer {
  cursor: pointer;
}
</style>