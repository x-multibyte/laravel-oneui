<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Sink - OneUI Components</title>
    <link rel="stylesheet" href="/vendor/oneui/css/oneui.min.css">
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4">OneUI Component Kitchen Sink</h1>
        
        <x-oneui::block title="Alerts">
            <x-oneui::alert variant="primary">Primary alert</x-oneui::alert>
            <x-oneui::alert variant="success" dismissible>Success alert with dismiss button</x-oneui::alert>
            <x-oneui::alert variant="warning">Warning alert</x-oneui::alert>
            <x-oneui::alert variant="danger">Danger alert</x-oneui::alert>
        </x-oneui::block>

        <x-oneui::block title="Buttons" class="mt-4">
            <x-oneui::button variant="primary">Primary</x-oneui::button>
            <x-oneui::button variant="secondary">Secondary</x-oneui::button>
            <x-oneui::button variant="success">Success</x-oneui::button>
            <x-oneui::button variant="danger">Danger</x-oneui::button>
            <x-oneui::button variant="warning">Warning</x-oneui::button>
        </x-oneui::block>

        <x-oneui::block title="Badges" class="mt-4">
            <x-oneui::badge variant="primary">Primary</x-oneui::badge>
            <x-oneui::badge variant="success">Success</x-oneui::badge>
            <x-oneui::badge variant="info">Info</x-oneui::badge>
            <x-oneui::badge variant="warning">Warning</x-oneui::badge>
            <x-oneui::badge variant="danger">Danger</x-oneui::badge>
        </x-oneui::block>

        <x-oneui::block title="Form Components" class="mt-4">
            <x-oneui::forms.input 
                name="email" 
                label="Email Address" 
                type="email" 
                placeholder="Enter your email" 
            />
            
            <x-oneui::forms.textarea 
                name="message" 
                label="Message" 
                rows="3" 
                placeholder="Enter your message" 
            />
            
            <x-oneui::forms.checkbox 
                name="terms" 
                label="I agree to terms and conditions" 
            />
            
            <x-oneui::forms.switch 
                name="notifications" 
                label="Enable notifications" 
            />
        </x-oneui::block>

        <x-oneui::block title="Progress Bars" class="mt-4">
            <x-oneui::progress value="25" variant="primary" />
            <x-oneui::progress value="50" variant="success" striped class="mt-2" />
            <x-oneui::progress value="75" variant="warning" striped animated class="mt-2" />
        </x-oneui::block>

        <x-oneui::block title="Widgets" class="mt-4">
            <div class="row">
                <div class="col-md-3">
                    <x-oneui::widgets.stat 
                        icon="fa fa-users"
                        title="Total Users"
                        value="1,234"
                        variant="primary"
                    />
                </div>
                <div class="col-md-3">
                    <x-oneui::widgets.stat 
                        icon="fa fa-shopping-cart"
                        title="Orders"
                        value="567"
                        variant="success"
                    />
                </div>
            </div>
        </x-oneui::block>
    </div>

    <script src="/vendor/oneui/js/oneui.app.min.js"></script>
</body>
</html>
