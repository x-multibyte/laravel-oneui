<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>User Profile - OneUI Laravel</title>
    <link rel="stylesheet" href="{{ asset('vendor/oneui/css/oneui.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <x-oneui::layouts.page-container>
        <x-oneui::layouts.header>
            <div class="content-header">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2">User Profile</h1>
            </div>
        </x-oneui::layouts.header>

        <x-oneui::layouts.main>
            <x-oneui::layouts.content>
                {{-- Profile Header --}}
                <x-oneui::block class="text-center mb-4">
                    <div class="py-4">
                        <x-oneui::avatar 
                            src="https://via.placeholder.com/128" 
                            size="128" 
                            rounded 
                            class="mb-3"
                        />
                        <h3 class="fw-bold mb-1">John Doe</h3>
                        <p class="text-muted">john.doe@example.com</p>
                        <div class="d-flex justify-content-center gap-2">
                            <x-oneui::badge variant="primary">Pro User</x-oneui::badge>
                            <x-oneui::badge variant="success">Verified</x-oneui::badge>
                        </div>
                    </div>
                </x-oneui::block>

                {{-- Profile Content with Tabs --}}
                <x-oneui::block>
                    <x-oneui::tabs :tabs="['Profile', 'Settings', 'Security', 'Activity']" active="Profile">
                        <x-slot:Profile>
                            <h4 class="mb-4">Personal Information</h4>
                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <x-oneui::forms.label for="first-name">First Name</x-oneui::forms.label>
                                        <x-oneui::forms.input name="first_name" value="John" />
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <x-oneui::forms.label for="last-name">Last Name</x-oneui::forms.label>
                                        <x-oneui::forms.input name="last_name" value="Doe" />
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <x-oneui::forms.label for="email">Email</x-oneui::forms.label>
                                    <x-oneui::forms.input name="email" type="email" value="john.doe@example.com" />
                                </div>

                                <div class="mb-4">
                                    <x-oneui::forms.label for="bio">Bio</x-oneui::forms.label>
                                    <textarea class="form-control" name="bio" rows="4" placeholder="Tell us about yourself...">Full-stack developer passionate about Laravel and modern web technologies.</textarea>
                                </div>

                                <x-oneui::button variant="primary">
                                    <i class="fa fa-save me-1"></i> Save Changes
                                </x-oneui::button>
                            </form>
                        </x-slot:Profile>

                        <x-slot:Settings>
                            <h4 class="mb-4">Account Settings</h4>
                            
                            <div class="mb-4">
                                <h5>Notifications</h5>
                                <x-oneui::forms.switch name="email_notifications" label="Email notifications" />
                                <x-oneui::forms.switch name="push_notifications" label="Push notifications" />
                                <x-oneui::forms.switch name="sms_notifications" label="SMS notifications" />
                            </div>

                            <div class="mb-4">
                                <h5>Privacy</h5>
                                <x-oneui::forms.switch name="profile_public" label="Make profile public" />
                                <x-oneui::forms.switch name="show_email" label="Show email address" />
                            </div>

                            <x-oneui::button variant="primary">Save Settings</x-oneui::button>
                        </x-slot:Settings>

                        <x-slot:Security>
                            <h4 class="mb-4">Security Options</h4>

                            <x-oneui::alert variant="info" class="mb-4">
                                <strong>Two-Factor Authentication</strong> is currently disabled. Enable it for better security.
                            </x-oneui::alert>

                            <form>
                                <div class="mb-4">
                                    <x-oneui::forms.label for="current-password">Current Password</x-oneui::forms.label>
                                    <x-oneui::forms.input name="current_password" type="password" />
                                </div>

                                <div class="mb-4">
                                    <x-oneui::forms.label for="new-password">New Password</x-oneui::forms.label>
                                    <x-oneui::forms.input name="new_password" type="password" />
                                </div>

                                <div class="mb-4">
                                    <x-oneui::forms.label for="confirm-password">Confirm New Password</x-oneui::forms.label>
                                    <x-oneui::forms.input name="password_confirmation" type="password" />
                                </div>

                                <x-oneui::button variant="warning">
                                    <i class="fa fa-key me-1"></i> Change Password
                                </x-oneui::button>
                            </form>
                        </x-slot:Security>

                        <x-slot:Activity>
                            <h4 class="mb-4">Recent Activity</h4>

                            <div class="timeline">
                                <div class="d-flex mb-4">
                                    <x-oneui::item variant="primary" class="me-3">
                                        <i class="fa fa-sign-in"></i>
                                    </x-oneui::item>
                                    <div>
                                        <strong>Logged in</strong>
                                        <div class="text-muted small">2 hours ago from Chrome on MacOS</div>
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <x-oneui::item variant="success" class="me-3">
                                        <i class="fa fa-edit"></i>
                                    </x-oneui::item>
                                    <div>
                                        <strong>Updated profile</strong>
                                        <div class="text-muted small">1 day ago</div>
                                    </div>
                                </div>

                                <div class="d-flex mb-4">
                                    <x-oneui::item variant="info" class="me-3">
                                        <i class="fa fa-key"></i>
                                    </x-oneui::item>
                                    <div>
                                        <strong>Changed password</strong>
                                        <div class="text-muted small">3 days ago</div>
                                    </div>
                                </div>
                            </div>
                        </x-slot:Activity>
                    </x-oneui::tabs>
                </x-oneui::block>
            </x-oneui::layouts.content>
        </x-oneui::layouts.main>
    </x-oneui::layouts.page-container>

    <script src="{{ asset('vendor/oneui/js/oneui.app.min.js') }}"></script>
</body>
</html>
