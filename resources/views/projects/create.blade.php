<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Incident') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" >
                @csrf
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <!-- Incident Name -->
                        <div class="mb-4">
                            <x-input-label for="name" :value="__('Incident Name')" />
                            <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" placeholder="Your Incident Name" :value="old('name')" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Company Name -->
                        <div class="mb-4">
                            <x-input-label for="company_name" :value="__('Company Name')" />
                            <x-text-input id="company_name" class="mt-1 block w-full" type="text" name="company_name" placeholder="Company Name" :value="old('company_name', $companyName ?? '')" required />
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>

                        <!-- Location -->
                        <div class="mb-4">
                            <x-input-label for="location" :value="__('Location')" />
                            <x-text-input id="location" class="mt-1 block w-full" type="text" name="location" placeholder="Location" :value="old('location')" required />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <!-- City -->
                        <div class="mb-4">
                            <x-input-label for="city" :value="__('City')" />
                            <x-text-input id="city" class="mt-1 block w-full" type="text" name="city" placeholder="City" :value="old('city')" required />
                            <x-input-error :messages="$errors->get('city')" class="mt-2" />
                        </div>

                        <!-- State -->
                        <div class="mb-4">
                            <x-input-label for="state" :value="__('State')" />
                            <x-text-input id="state" class="mt-1 block w-full" type="text" name="state" placeholder="State" :value="old('state')" required />
                            <x-input-error :messages="$errors->get('state')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea name="description" id="description" class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm" rows="4" placeholder="Project Description" required>{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Date -->
                        <div class="mb-4">
                            <x-input-label for="date" :value="__('Date')" />
                            <x-text-input id="date" class="mt-1 block w-full" type="date" name="date" :value="old('date')" required />
                            <x-input-error :messages="$errors->get('date')" class="mt-2" />
                        </div>

                        <!-- Time -->
                        <div class="mb-4">
                            <x-input-label for="time" :value="__('Time')" />
                            <x-text-input id="time" class="mt-1 block w-full" type="time" name="time" :value="old('time')" required />
                            <x-input-error :messages="$errors->get('time')" class="mt-2" />
                        </div>

                        <!-- Multiple Image Upload -->
                        <div class="mb-4">
                            <x-input-label for="images" :value="__('Upload Images')" />
                            <input type="file" name="images[]" id="images" class="mt-1 block w-full" multiple />
                            <x-input-error :messages="$errors->get('images')" class="mt-2" />
                        </div>

                        <!-- Multiple Document Upload -->
                        <div class="mb-4">
                            <x-input-label for="documents" :value="__('Upload Documents')" />
                            <input type="file" name="documents[]" id="documents" class="mt-1 block w-full" multiple />
                            <x-input-error :messages="$errors->get('documents')" class="mt-2" />
                        </div>
                    </div>

                </div>



                <div id="materials-section" class="mb-4">
                    <div class="mt-10 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <div class="material mb-4" id="material-0">
                                <h4 class="font-semibold text-md text-gray-800 leading-tight mb-2">Material</h4>
                                <x-text-input
                                    id="material-name-0"
                                    name="materials[0][name]"
                                    class="mt-1 block w-full"
                                    placeholder="Material Name"
                                    required
                                />
                                <x-input-error :messages="$errors->get('materials.0.name')" class="mt-2" />

                                <x-input-label for="material-ignition-0" :value="__('Ignition')" class="mt-4" />
                                <select
                                    name="materials[0][ignition]"
                                    id="material-ignition-0"
                                    class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option value="0" selected>n/a</option>
                                    <option value="1">Hot metal</option>
                                    <option value="2">Hot Metal</option>
                                    <option value="3">Spray</option>
                                    <option value="4">Hot Surface</option>
                                    <option value="5">Arching from electrical</option>
                                </select>
                                <x-input-error :messages="$errors->get('materials.0.ignition')" class="mt-2" />

                                <x-text-input
                                    id="material-ignition-details-0"
                                    name="materials[0][ignition_details]"
                                    class="mt-1 block w-full"
                                    placeholder="Details"
                                />
                                <x-input-error :messages="$errors->get('materials.0.ignition_details')" class="mt-2" />

                                <x-input-label for="material-oxygen-0" :value="__('Oxygen')" class="mt-4" />
                                <select
                                    name="materials[0][oxygen]"
                                    id="material-oxygen-0"
                                    class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option value="0" selected>n/a</option>
                                    <option value="1">Inert</option>
                                    <option value="2">Compressed air</option>
                                    <option value="3">Oxygen (21%v/v)</option>
                                    <option value="4">Extra rich Oxygen (>21%v/v)</option>
                                    <option value="5">Force open cover</option>
                                </select>
                                <x-input-error :messages="$errors->get('materials.0.oxygen')" class="mt-2" />

                                <x-text-input
                                    id="material-oxygen-details-0"
                                    name="materials[0][oxygen_details]"
                                    class="mt-1 block w-full"
                                    placeholder="Details"
                                />
                                <x-input-error :messages="$errors->get('materials.0.oxygen_details')" class="mt-2" />

                                <x-input-label for="material-combustible-0" :value="__('Combustible')" class="mt-4" />
                                <select
                                    name="materials[0][combustible]"
                                    id="material-combustible-0"
                                    class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option value="0" selected>n/a</option>
                                    <option value="1">Polymer</option>
                                    <option value="2">Wood</option>
                                    <option value="3">Flour</option>
                                    <option value="4">Metal</option>
                                    <option value="5">Sugar</option>
                                </select>
                                <x-input-error :messages="$errors->get('materials.0.combustible')" class="mt-2" />

                                <x-text-input
                                    id="material-combustible-details-0"
                                    name="materials[0][combustible_details]"
                                    class="mt-1 block w-full"
                                    placeholder="Details"
                                />
                                <x-input-error :messages="$errors->get('materials.0.combustible_details')" class="mt-2" />

                                <x-input-label for="material-confinement-0" :value="__('Confinement')" class="mt-4" />
                                <select
                                    name="materials[0][confinement]"
                                    id="material-confinement-0"
                                    class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option value="0" selected>n/a</option>
                                    <option value="1">Dust collector</option>
                                    <option value="2">Local Exhaust Ventilation</option>
                                    <option value="3">Conveyor</option>
                                    <option value="4">Silo</option>
                                    <option value="5">Screw conveyor</option>
                                </select>
                                <x-input-error :messages="$errors->get('materials.0.confinement')" class="mt-2" />

                                <x-text-input
                                    id="material-confinement-details-0"
                                    name="materials[0][confinement_details]"
                                    class="mt-1 block w-full"
                                    placeholder="Details"
                                />
                                <x-input-error :messages="$errors->get('materials.0.confinement_details')" class="mt-2" />

                                <x-input-label for="material-dispersion-0" :value="__('Dispersion')" class="mt-4" />
                                <select
                                    name="materials[0][dispersion]"
                                    id="material-dispersion-0"
                                    class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm"
                                    required
                                >
                                    <option value="0" selected>n/a</option>
                                    <option value="1">Operation</option>
                                    <option value="2">Air blower</option>
                                    <option value="3">Maintenance</option>
                                    <option value="4">Extinguisher</option>
                                    <option value="5">Vibration</option>
                                </select>
                                <x-input-error :messages="$errors->get('materials.0.dispersion')" class="mt-2" />

                                <x-text-input
                                    id="material-dispersion-details-0"
                                    name="materials[0][dispersion_details]"
                                    class="mt-1 block w-full"
                                    placeholder="Details"
                                />
                                <x-input-error :messages="$errors->get('materials.0.dispersion_details')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add the button here, inside the form but after the materials section -->
                <div class="mt-10 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between">
                            <x-secondary-button onclick="addMaterial()">
                                {{ __('Add Another Material') }}
                            </x-secondary-button>
                            <x-primary-button>
                                {{ __('Submit') }}
                            </x-primary-button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function addMaterial() {
            const materialsSection = document.getElementById('materials-section');
            const materialsCount = materialsSection.children.length;
            const newMaterial = document.createElement('div');
            newMaterial.classList.add('material', 'mb-4');
            newMaterial.id = `material-${materialsCount}`;
            newMaterial.innerHTML = `
                <div class="mt-10 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h4 class="font-semibold text-md text-gray-800 leading-tight mb-2">Material</h4>
                        <x-text-input name="materials[${materialsCount}][name]" id="material-name-${materialsCount}" class="mt-1 block w-full" placeholder="Material Name" required />
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.name')" class="mt-2" />

                        <x-input-label for="material-ignition-${materialsCount}" class="mt-4">Ignition</x-input-label>
                        <select name="materials[${materialsCount}][ignition]" id="material-ignition-${materialsCount}" class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm" required>
                            <option value="0" selected>n/a</option>
                            <option value="1">Hot metal</option>
                            <option value="2">Hot Metal</option>
                            <option value="3">Spray</option>
                            <option value="4">Hot Surface</option>
                            <option value="5">Arching from electrical</option>
                        </select>
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.ignition')" class="mt-2" />
                        <x-text-input name="materials[${materialsCount}][ignition_details]" id="material-ignition-details-${materialsCount}" class="mt-1 block w-full" placeholder="Details" />
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.ignition_details')" class="mt-2" />

                        <x-input-label for="material-oxygen-${materialsCount}" class="mt-4">Oxygen</x-input-label>
                        <select name="materials[${materialsCount}][oxygen]" id="material-oxygen-${materialsCount}" class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm" required>
                            <option value="0" selected>n/a</option>
                            <option value="1">Inert</option>
                            <option value="2">Compressed air</option>
                            <option value="3">Oxygen (21%v/v)</option>
                            <option value="4">Extra rich Oxygen (>21%v/v)</option>
                            <option value="5">Force open cover</option>
                        </select>
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.oxygen')" class="mt-2" />
                        <x-text-input name="materials[${materialsCount}][oxygen_details]" id="material-oxygen-details-${materialsCount}" class="mt-1 block w-full" placeholder="Details" />
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.oxygen_details')" class="mt-2" />

                        <x-input-label for="material-combustible-${materialsCount}" class="mt-4">Combustible</x-input-label>
                        <select name="materials[${materialsCount}][combustible]" id="material-combustible-${materialsCount}" class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm" required>
                            <option value="0" selected>n/a</option>
                            <option value="1">Polymer</option>
                            <option value="2">Wood</option>
                            <option value="3">Flour</option>
                            <option value="4">Metal</option>
                            <option value="5">Sugar</option>
                        </select>
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.combustible')" class="mt-2" />
                        <x-text-input name="materials[${materialsCount}][combustible_details]" id="material-combustible-details-${materialsCount}" class="mt-1 block w-full" placeholder="Details" />
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.combustible_details')" class="mt-2" />

                        <x-input-label for="material-confinement-${materialsCount}" class="mt-4">Confinement</x-input-label>
                        <select name="materials[${materialsCount}][confinement]" id="material-confinement-${materialsCount}" class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm" required>
                            <option value="0" selected>n/a</option>
                            <option value="1">Dust collector</option>
                            <option value="2">Local Exhaust Ventillation</option>
                            <option value="3">Conveyor</option>
                            <option value="4">Silo</option>
                            <option value="5">Screw conveyor</option>
                        </select>
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.confinement')" class="mt-2" />
                        <x-text-input name="materials[${materialsCount}][confinement_details]" id="material-confinement-details-${materialsCount}" class="mt-1 block w-full" placeholder="Details" />
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.confinement_details')" class="mt-2" />

                        <x-input-label for="material-dispersion-${materialsCount}" class="mt-4">Dispersion</x-input-label>
                        <select name="materials[${materialsCount}][dispersion]" id="material-dispersion-${materialsCount}" class="mt-1 block w-full border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 rounded-md shadow-sm" required>
                            <option value="0" selected>n/a</option>
                            <option value="1">Operation</option>
                            <option value="2">Air blower</option>
                            <option value="3">Maintenance</option>
                            <option value="4">Extinguisher</option>
                            <option value="5">Vibration</option>
                        </select>
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.dispersion')" class="mt-2" />
                        <x-text-input name="materials[${materialsCount}][dispersion_details]" id="material-dispersion-details-${materialsCount}" class="mt-1 block w-full" placeholder="Details" />
                        <x-input-error :messages="$errors->get('materials.${materialsCount}.dispersion_details')" class="mt-2" />

                        <div class="flex justify-center">
                            <x-danger-button class="mt-5" onclick="removeMaterial(${materialsCount})">
                                {{ __('Remove Material') }}
                            </x-danger-button>
                        </div>
                    </div>


                </div>
            `;
            materialsSection.appendChild(newMaterial);
        }

        function removeMaterial(index) {
            const materialToRemove = document.getElementById(`material-${index}`);
            materialToRemove.remove();
        }
    </script>
</x-app-layout>
