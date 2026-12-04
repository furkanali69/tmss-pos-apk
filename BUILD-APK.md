# APK বানানোর সহজ উপায় (Android Studio ছাড়া)
1. github.com-এ একটি নতুন (Private) repository খুলুন।
2. এই ফোল্ডারের সব ফাইল (লুকানো `.github` ফোল্ডারসহ) সেখানে upload করুন।
3. repository-র **Actions** ট্যাবে যান → **Build APK** → **Run workflow**।
4. ৩-৫ মিনিট পর run-এর পাতায় **Artifacts** থেকে `tmss-pos-apk` ডাউনলোড করুন; zip-এর ভেতরে `app-debug.apk`।
5. ফোনে APK ইনস্টল করুন (Unknown sources অনুমতি দিতে হবে)।
