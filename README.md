
```
PinjolQU
├─ .editorconfig
├─ app
│  ├─ Http
│  │  ├─ Controllers
│  │  │  ├─ Admin
│  │  │  │  ├─ AdminKycController.php
│  │  │  │  ├─ AdminLoanController.php
│  │  │  │  └─ AdminLoginController.php
│  │  │  ├─ Api
│  │  │  │  ├─ AuthController.php
│  │  │  │  ├─ KycController.php
│  │  │  │  ├─ LoanApiController.php
│  │  │  │  └─ LoanController.php
│  │  │  ├─ Auth
│  │  │  │  ├─ AuthenticatedSessionController.php
│  │  │  │  ├─ NewPasswordController.php
│  │  │  │  ├─ PasswordResetLinkController.php
│  │  │  │  └─ RegisterController.php
│  │  │  ├─ Controller.php
│  │  │  ├─ KycController.php
│  │  │  ├─ LoanController.php
│  │  │  ├─ PaymentController.php
│  │  │  └─ ProfileController.php
│  │  └─ Middleware
│  │     └─ AdminAuthenticated.php
│  ├─ Models
│  │  ├─ Admin.php
│  │  ├─ LoanApplication.php
│  │  ├─ Payment.php
│  │  └─ User.php
│  └─ Providers
│     └─ AppServiceProvider.php
├─ artisan
├─ bootstrap
│  ├─ app.php
│  ├─ cache
│  │  ├─ config.php
│  │  ├─ events.php
│  │  ├─ packages.php
│  │  ├─ routes-v7.php
│  │  └─ services.php
│  └─ providers.php
├─ composer.json
├─ composer.lock
├─ config
│  ├─ app.php
│  ├─ auth.php
│  ├─ cache.php
│  ├─ database.php
│  ├─ filesystems.php
│  ├─ logging.php
│  ├─ mail.php
│  ├─ ocr.php
│  ├─ queue.php
│  ├─ sanctum.php
│  ├─ services.php
│  └─ session.php
├─ database
│  ├─ factories
│  │  └─ UserFactory.php
│  ├─ migrations
│  │  ├─ 2025_01_01_100000_add_kyc_to_users_table.php
│  │  ├─ 2025_02_01_100000__create_loan_applications_table.php
│  │  ├─ 2025_03_01_100000__admins.php
│  │  ├─ 2025_04_01_100000_create_payments_table.php
│  │  ├─ 2025_12_03_171229_create_sessions_table.php
│  │  ├─ 2025_12_04_102639_create_password_reset_tokens_table.php
│  │  ├─ 2025_12_04_132610_add_profile_data_to_users_table.php
│  │  ├─ 2025_12_04_134719_add_ktp_photo_to_users_table.php
│  │  ├─ 2025_12_06_085214_add_phone_number_to_users_table.php
│  │  ├─ 2026_01_04_120101_create_personal_access_tokens_table.php
│  │  ├─ 2026_01_11_095846_create_jobs_table.php
│  │  └─ 2026_01_11_095950_add_ocr_data_to_users_table.php
│  └─ seeders
│     └─ DatabaseSeeder.php
├─ laravel_structure.txt
├─ package.json
├─ phpunit.xml
├─ public
│  ├─ %SystemDrive%
│  │  └─ ProgramData
│  │     └─ Microsoft
│  │        └─ Windows
│  │           └─ Caches
│  │              ├─ cversions.2.db
│  │              ├─ {6AF0698E-D558-4F6E-9B3C-3716689AF493}.2.ver0x0000000000000001.db
│  │              └─ {DDF571F2-BE98-426D-8288-1A9A39C3FDA2}.2.ver0x0000000000000001.db
│  ├─ .htaccess
│  ├─ favicon.ico
│  ├─ index.php
│  └─ robots.txt
├─ README.md
├─ resources
│  ├─ css
│  │  └─ app.css
│  ├─ js
│  │  ├─ app.js
│  │  └─ bootstrap.js
│  └─ views
│     ├─ admin
│     │  ├─ dashboard.blade.php
│     │  ├─ kyc
│     │  │  └─ index.blade.php
│     │  ├─ layout.blade.php
│     │  ├─ loans
│     │  │  └─ index.blade.php
│     │  └─ login.blade.php
│     ├─ auth
│     │  ├─ forgot-password.blade.php
│     │  ├─ login.blade.php
│     │  ├─ register.blade.php
│     │  └─ reset-password.blade.php
│     ├─ layouts
│     │  └─ app.blade.php
│     ├─ user
│     │  ├─ dashboard.blade.php
│     │  ├─ kyc_form.blade.php
│     │  ├─ loan_create.blade.php
│     │  ├─ loan_status.blade.php
│     │  └─ profile
│     │     └─ edit.blade.php
│     └─ welcome.blade.php
├─ routes
│  ├─ admin.php
│  ├─ api.php
│  ├─ console.php
│  └─ web.php
├─ storage
│  ├─ app
│  │  ├─ ktp
│  │  │  ├─ 4YtEaBnSJnpbA4ZIvlcknkRgQ3Z1jky83wd9R1CT.jpg
│  │  │  ├─ Ca10nAHCNSm9pqG8BtHtrl7henfb80Jr2yNiRkrt.jpg
│  │  │  ├─ gZsTLOIeIRlpbOZVhujG2MILmnS7wZOwyE6h5ZgM.jpg
│  │  │  ├─ HUGvsWWCkurz1urA6OnfaC7I4k0raMzUND9SgmDV.png
│  │  │  ├─ ktp.png
│  │  │  ├─ lcENNQPkAqng3Jn31ljYAAvsKD9nTlrhdduildhw.jpg
│  │  │  └─ LF2RHkxjqP7hAZOKQsWfIYLB2hzu7UmqJVm5utd7.png
│  │  ├─ private
│  │  │  └─ private
│  │  │     └─ ktp
│  │  │        └─ ktp.jpg
│  │  └─ public
│  ├─ framework
│  │  ├─ cache
│  │  │  └─ data
│  │  ├─ sessions
│  │  ├─ testing
│  │  └─ views
│  │     ├─ 00cb1450da6ac5e9c07d04c66dee3bd7.php
│  │     ├─ 02a2d4bfe6e79725d93d6fa1b51f002c.php
│  │     ├─ 04f313e41fdef6a1b6f6b7881091107e.php
│  │     ├─ 079de833a1ea1c325876edbfc8463396.php
│  │     ├─ 087ba4b562e9ee25b367d44a0e8ece3a.php
│  │     ├─ 0f8c057d7816373913f21260196d0540.php
│  │     ├─ 0ffb8558b3ce49387ec8a7de4f8400af.php
│  │     ├─ 10c84305ddb4131e15bab5df31bb8570.php
│  │     ├─ 11860f164918541c8fd80826af89f844.php
│  │     ├─ 130d31112a89a6442d8c59230b4c4b66.php
│  │     ├─ 20b4d3de2c859c8aed6b08197a43fb27.php
│  │     ├─ 22eda8143f2725bc6d1d125aeb86a4e0.php
│  │     ├─ 259d0a787ab1ccc2c7468caff2a3e9fe.php
│  │     ├─ 2f3207d9e0e0d7bd564df8ba1873c4a1.php
│  │     ├─ 301baae7a3288a9558f188ef742a9297.php
│  │     ├─ 35c8a432aaf60ee4ce7f07e209ac084d.php
│  │     ├─ 38fc1a424ac16d36526223d8ec57a6de.php
│  │     ├─ 4191e2c5bb7f04e9fed3e73a935f1a5c.php
│  │     ├─ 41ad1f2c2b2d9ccbc6fe033c3b5a2ba2.php
│  │     ├─ 42e479fc52f501c77d3297151573a8eb.php
│  │     ├─ 4439340b40e124ff30941f7cfcd72347.php
│  │     ├─ 45c42551d26f7827fd794d650134bc9a.php
│  │     ├─ 468f03eb0bcca883313aadd40084c18e.php
│  │     ├─ 49dceb867664eb06bb280e8ea74b781b.php
│  │     ├─ 4cc038d22163d9ad0333239b080fcdba.php
│  │     ├─ 5136c6612c73fbb5c63630e6f6386956.php
│  │     ├─ 591e4382b6edac4e3e95690edc6e6e82.php
│  │     ├─ 60ca60da23bb35282b1fa88111bbd9a4.php
│  │     ├─ 635ebcafa4b013fa70345ef565b678c0.php
│  │     ├─ 66dbdd4ff8b571a0c7bccaf96b88ca03.php
│  │     ├─ 6996757bf47ebc4813ae7840e5b6c473.php
│  │     ├─ 6a1f044b0b786b666e26bd7053cf49e9.php
│  │     ├─ 6afdba603e815af7d2fb0e4106eb7dc9.php
│  │     ├─ 6f95e2d1256bffedcfbad25286cd8c57.php
│  │     ├─ 71afe5ebc3a5f3db247c0cd9b6b56236.php
│  │     ├─ 75913b1117f3de6acc63bb5ebb6acc32.php
│  │     ├─ 7683485f3008a99e1e93fba551c64872.php
│  │     ├─ 7a27cde89ad4965827eb28610fc1fcb3.php
│  │     ├─ 7d23a33a7ce702dc71b95276bde52c2a.php
│  │     ├─ 7d8acc4ba275400870f06ca717ea281e.php
│  │     ├─ 8139b295342a4881484118d9b2291e24.php
│  │     ├─ 8350a553b5151ac1499f82116d432da3.php
│  │     ├─ 83eeb293d7c4e8ea7adcb3df66ce9564.php
│  │     ├─ 8439d1084fc8eeac37bac54388235d28.php
│  │     ├─ 89c28a7a594bb8c5b94b7399fc69da35.php
│  │     ├─ 8eadca5eaa5d0b587cea5844f9eeae5b.php
│  │     ├─ 91afe3c9ce325de15b88c378f8309993.php
│  │     ├─ 92a59acac49105c01a05c259926c69ce.php
│  │     ├─ 9444608d41e2e5a0795f3b37e372aac0.php
│  │     ├─ 9c199949475e03612a618fafd7962630.php
│  │     ├─ 9d6367696490a9ffa744cb72e5c575d0.php
│  │     ├─ a0ea2f19ec0cef8133f114f1b81d348f.php
│  │     ├─ a645909e24d71321c0329e325ab41343.php
│  │     ├─ ad8c4e1db78331aff3bc8f4cf0022083.php
│  │     ├─ ae0e71e625b534eb668660d9aa62bd51.php
│  │     ├─ af5852a5e281a736a5433c7ccdd06887.php
│  │     ├─ b3de13fdb0d82536b843ef1d1aa0caf1.php
│  │     ├─ bbfa279289064cbda8868fef1ddb1c12.php
│  │     ├─ bd14c2739f5a6d85e24ae3ef97196330.php
│  │     ├─ bdc0e66a275f03c23d5995102156da3a.php
│  │     ├─ be1b2a90507074019050b0b7480a3932.php
│  │     ├─ c0f816da658fecea056b43d5e94e5ff1.php
│  │     ├─ c7cdb77329d7c5da9ce89b6b3d52d79e.php
│  │     ├─ c94593c6aab3f019c3adc0544e58667b.php
│  │     ├─ ca2af48cb185ef22e75cb94637a26d30.php
│  │     ├─ cb2981d8f4585c6ee13afb4d5eabe0ba.php
│  │     ├─ cc58c75dea2ce91393ae2991596c53ba.php
│  │     ├─ cf7e10a9dbf7c5c492b0ec339cc1e04c.php
│  │     ├─ d1124d32a74570f3b91b71b63ab0cdee.php
│  │     ├─ d13908153bea33bad21ed620786064ab.php
│  │     ├─ d43b67b57d9817520a1432f89f299ebb.php
│  │     ├─ d6417f3a3d7c70f3eaffefce56814a60.php
│  │     ├─ e4fe2173d1c182aa00604dc3401c4f3c.php
│  │     ├─ e669e59ee9a1454773c3f09164126674.php
│  │     ├─ e71d847cf3bdccf112dcf14861f0d899.php
│  │     ├─ e8b35c41ab42c141d378f7ba9931a3de.php
│  │     ├─ ed181d2b49508faaef68d238df1610e3.php
│  │     ├─ f182b3a8e602bfe6e7b2c6cc4a4e1d22.php
│  │     ├─ f6c508a94c67d3739dd624c742ffc46f.php
│  │     ├─ fa8655cbc3522553283dc3606c02420c.php
│  │     ├─ fb63bd9fabe9f1a239dc40d4bdfc4acc.php
│  │     └─ fe3bb6b1ba839f998a7c84691019a0ab.php
│  └─ logs
├─ struktur.txt
├─ tests
│  ├─ Feature
│  │  └─ ExampleTest.php
│  ├─ TestCase.php
│  └─ Unit
│     └─ ExampleTest.php
└─ vite.config.js

```