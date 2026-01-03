<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Seller - Prominno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            position: fixed;
            padding: 20px;
            color: white;
        }
        .logo { text-align: center; margin-bottom: 40px; }
        .logo h2 { font-size: 24px; margin-bottom: 5px; }
        .nav-links { list-style: none; }
        .nav-links li { margin-bottom: 10px; }
        .nav-links a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .nav-links a:hover, .nav-links a.active {
            background: rgba(255,255,255,0.2);
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 800px;
        }
        .required:after {
            content: " *";
            color: red;
        }
        .state-option {
            display: none;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h2>PROMINNO</h2>
            <p>Admin Portal</p>
        </div>
        <ul class="nav-links">
            <li><a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a href="{{ route('admin.sellers') }}"><i class="bi bi-people me-2"></i>Sellers</a></li>
            <li><a href="{{ route('admin.countries') }}"><i class="bi bi-globe me-2"></i>Countries</a></li>
            <li><a href="{{ route('admin.skills') }}"><i class="bi bi-tools me-2"></i>Skills</a></li>
            <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a></li>
        </ul>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Create New Seller</h1>
            <a href="{{ route('admin.sellers') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Sellers
            </a>
        </div>

        <div class="form-container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.create-seller') }}" id="sellerForm">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label required">First Name</label>
                        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                               value="{{ old('first_name') }}" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                               value="{{ old('last_name') }}">
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label required">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Mobile Number</label>
                        <input type="text" name="mobile_no" class="form-control @error('mobile_no') is-invalid @enderror" 
                               value="{{ old('mobile_no') }}" required>
                        @error('mobile_no')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label required">Country</label>
                        <select name="country_id" class="form-control @error('country_id') is-invalid @enderror" required id="country_id">
                            <option value="">Select Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('country_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">State</label>
                        <select name="state_id" class="form-control @error('state_id') is-invalid @enderror" required id="state_id">
                            <option value="">Select State</option>
                            <!-- All states loaded here but hidden initially -->
                            @foreach($states as $state)
                                <option value="{{ $state->id }}" 
                                        class="state-option" 
                                        data-country="{{ $state->country_id }}"
                                        {{ old('state_id') == $state->id ? 'selected' : '' }}>
                                    {{ $state->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('state_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label required">Skills</label>
                    <div class="row">
                        @foreach($skills as $skill)
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="skills[]" 
                                           value="{{ $skill->id }}" id="skill{{ $skill->id }}"
                                           {{ is_array(old('skills')) && in_array($skill->id, old('skills')) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="skill{{ $skill->id }}">
                                        {{ $skill->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('skills')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    @error('skills.*')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label required">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-person-plus me-1"></i> Create Seller
                    </button>
                    <a href="{{ route('admin.sellers') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countrySelect = document.getElementById('country_id');
            const stateSelect = document.getElementById('state_id');
            const stateOptions = document.querySelectorAll('.state-option');
            
            // Function to filter states based on selected country
            function filterStates() {
                const selectedCountryId = countrySelect.value;
                
                // Hide all state options first
                stateOptions.forEach(option => {
                    option.style.display = 'none';
                    option.disabled = true;
                });
                
                // Show only states for selected country
                if (selectedCountryId) {
                    const filteredStates = Array.from(stateOptions).filter(
                        option => option.getAttribute('data-country') === selectedCountryId
                    );
                    
                    if (filteredStates.length > 0) {
                        filteredStates.forEach(state => {
                            state.style.display = 'block';
                            state.disabled = false;
                        });
                        
                        // Select the first state if none is selected
                        const currentValue = stateSelect.value;
                        if (!currentValue || !Array.from(filteredStates).some(s => s.value === currentValue)) {
                            stateSelect.value = filteredStates[0].value;
                        }
                    } else {
                        // No states for this country
                        const noStateOption = document.createElement('option');
                        noStateOption.value = '';
                        noStateOption.textContent = 'No states available';
                        noStateOption.disabled = true;
                        stateSelect.appendChild(noStateOption);
                        stateSelect.value = '';
                    }
                } else {
                    // No country selected
                    stateSelect.value = '';
                }
            }
            
            // Event listener for country change
            countrySelect.addEventListener('change', filterStates);
            
            // Initial filter on page load
            filterStates();
            
            // Handle form submission validation
            document.getElementById('sellerForm').addEventListener('submit', function(e) {
                const selectedState = stateSelect.value;
                const selectedCountry = countrySelect.value;
                
                if (selectedCountry && !selectedState) {
                    e.preventDefault();
                    alert('Please select a state for the selected country.');
                    stateSelect.focus();
                }
                
                // Validate state belongs to country
                if (selectedState && selectedCountry) {
                    const selectedStateOption = stateSelect.querySelector(`option[value="${selectedState}"]`);
                    if (selectedStateOption && selectedStateOption.getAttribute('data-country') !== selectedCountry) {
                        e.preventDefault();
                        alert('Selected state does not belong to the selected country.');
                        stateSelect.focus();
                    }
                }
            });
        });
    </script>
</body>
</html>