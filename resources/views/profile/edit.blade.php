<x-app-layout>
    <div class="container-fluid fade-in-up pb-5">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-6 fw-bold mb-1">Profile Settings</h1>
                <p class="text-muted mb-0">Manage your account details and security preferences.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="card border-0 rounded-4 shadow-sm mb-4 fade-in-up delay-100">
                    <div class="card-body p-4 p-sm-5">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="card border-0 rounded-4 shadow-sm mb-4 fade-in-up delay-200">
                    <div class="card-body p-4 p-sm-5">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="card border-0 rounded-4 shadow-sm fade-in-up delay-300 border-danger border-opacity-25" style="border: 1px solid #f87171 !important;">
                    <div class="card-body p-4 p-sm-5">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
