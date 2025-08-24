<x-app-layout>
  <main>
      <div class="container-small">
          <h1 class="car-details-page-title">Add new car</h1>
          <form action="{{ route('car.store') }}" method="POST" enctype="multipart/form-data" class="card add-new-car-form">
              @csrf
              <div class="form-content">
                  <div class="form-details">
                      <div class="row">
                          <div class="col">
                              <div class="form-group">
                                  <label>Maker</label>
                                  <select id="maker-select" name="maker_id" class="form-control" required>
                                      <option value="">Select Maker</option>
                                      @foreach ($makers as $maker)
                                          <option value="{{ $maker->id }}">{{ $maker->name }}</option>
                                      @endforeach
                                  </select>
                              </div>
                          </div>
                          <div class="col">
                              <div class="form-group">
                                  <label>Model</label>
                                  <select id="model-select" name="model_id" class="form-control" required>
                                      <option value="">Select Model</option>
                                  </select>
                              </div>
                          </div>
                          <div class="col">
                              <div class="form-group">
                                  <label>Year</label>
                                  <select name="year" class="form-control" required>
                                      <!-- Year options -->
                                      @foreach (range(1990, date('Y')) as $year)
                                          <option value="{{ $year }}">{{ $year }}</option>
                                      @endforeach
                                  </select>
                              </div>
                          </div>
                      </div>
                      <!-- More fields like price, VIN, mileage, etc. -->
                      <div class="form-group">
                        <label>Price ($)</label>
                        <input type="number" name="price" class="form-control" required />
                    </div>
                    
                    <div class="form-group">
                        <label>VIN</label>
                        <input type="text" name="vin" class="form-control" required />
                    </div>
                    
                    <div class="form-group">
                        <label>Mileage (km)</label>
                        <input type="number" name="mileage" class="form-control" required />
                    </div>
                    
                    <div class="form-group">
                        <label>Published At</label>
                        <input type="date" name="published_at" class="form-control" value="{{ now()->format('Y-m-d') }}" required />
                    </div>
                      <div class="form-group">
                          <label>Car Type</label>
                          <select name="car_type_id" class="form-control" required>
                              <option value="">Select Car Type</option>
                              @foreach ($carTypes as $carType)
                                  <option value="{{ $carType->id }}">{{ $carType->name }}</option>
                              @endforeach
                          </select>
                      </div>
                      <div class="form-group">
                          <label>Fuel Type</label>
                          <select name="fuel_type_id" class="form-control" required>
                              <option value="">Select Fuel Type</option>
                              @foreach ($fuelTypes as $fuelType)
                                  <option value="{{ $fuelType->id }}">{{ $fuelType->name }}</option>
                              @endforeach
                          </select>
                      </div>
                      <div class="form-group">
                          <label>City</label>
                          <select name="city_id" class="form-control" required>
                              <option value="">Select City</option>
                              @foreach ($cities as $city)
                                  <option value="{{ $city->id }}">{{ $city->name }}</option>
                              @endforeach
                          </select>
                      </div>
                      <div class="form-group">
                          <label>Address</label>
                          <input type="text" name="address" class="form-control" required />
                      </div>
                      <div class="form-group">
                          <label>Phone</label>
                          <input type="text" name="phone" class="form-control" required />
                      </div>
                      <div class="form-group">
                          <label>Detailed Description</label>
                          <textarea name="description" rows="10" class="form-control" required></textarea>
                      </div>
                  </div>
                  <div class="form-images">
                    <div class="form-image-upload">
                      <div class="upload-placeholder">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke-width="1.5"
                          stroke="currentColor"
                          style="width: 48px"
                        >
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                          />
                        </svg>
                      </div>
                      <input type="file" name="images[]" multiple> <!-- allow multiple uploads -->
                    </div>
                    <div id="imagePreviews" class="car-form-images"></div>
                  </div>
              </div>

              <div class="p-medium" style="width: 100%">
                  <div class="flex justify-end gap-1">
                      <button type="reset" class="btn btn-default">Reset</button>
                      <button type="submit" class="btn btn-primary">Submit</button>
                  </div>
              </div>
          </form>
      </div>
  </main>

  <script>
    const fileInput = document.querySelector('input[name="images[]"]');
    const previewContainer = document.getElementById('imagePreviews');

    fileInput.addEventListener('change', function() {
        previewContainer.innerHTML = ''; // Clear previous previews

        Array.from(this.files).forEach(file => {
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.classList.add('preview-image'); // optional, for styling
                img.style.width = '120px'; // adjust size
                img.style.height = 'auto';
                img.style.margin = '5px';
                img.style.objectFit = 'cover';
                previewContainer.appendChild(img);
            };

            reader.readAsDataURL(file);
        });
    });
      document.getElementById('maker-select').addEventListener('change', function () {
          let makerId = this.value;
          let modelSelect = document.getElementById('model-select');
          modelSelect.innerHTML = '<option value="">Loading...</option>';

          fetch(`/api/models/${makerId}`)
              .then(response => response.json())
              .then(data => {
                  modelSelect.innerHTML = '<option value="">Select Model</option>';
                  data.forEach(model => {
                      let option = document.createElement('option');
                      option.value = model.id;
                      option.textContent = model.name;
                      modelSelect.appendChild(option);
                  });
              })
              .catch(error => {
                  modelSelect.innerHTML = '<option value="">Error loading models</option>';
              });
      });
  </script>
</x-app-layout>