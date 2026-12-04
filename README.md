# TMSS POS Mobile APK Starter

এই প্রজেক্টটি আপনার বিদ্যমান Laravel POS সিস্টেমের (`/pos/terminal`) সাথে সংযুক্ত একটি **Android APK** তৈরি করার জন্য প্রস্তুতকৃত স্টার্টার প্যাকেজ।

## ধাপ ১: Laravel সার্ভার চালু ও নেটওয়ার্ক অ্যাক্সেস
আপনার Laravel প্রজেক্ট ফোল্ডারে গিয়ে নিচের কমান্ড দিয়ে সার্ভার চালু করুন (যাতে ফোন থেকে কানেক্ট করা যায়):

```bash
XAMPP Control Panel থেকে Apache এবং MySQL Start করুন। ফোন ও PC একই Wi-Fi/LAN-এ রাখুন।
```

আপনার কম্পিউটারের লোকাল IP দেখতে (Windows):
```powershell
ipconfig
```
ধরুন আপনার IPv4 Address হলো `192.168.0.105` — তাহলে ফোনের অ্যাপে সার্ভার URL হবে `http://192.168.0.105` (XAMPP Apache-এর ডিফল্ট port 80 হলে) (অথবা লাইভ ডোমেইন থাকলে `https://your-domain.com`)।

## ধাপ ২: Capacitor দিয়ে Android প্রজেক্ট ও APK তৈরি
এই ফোল্ডারের ভেতরে টার্মিনাল খুলে নিচের কমান্ডগুলো চালান (Node.js এবং Android Studio ইনস্টল থাকতে হবে):

```bash
npm install
npx cap add android
npx cap sync android
```

এরপর Android Studio খুলতে:
```bash
npx cap open android
```
Android Studio-তে **Build > Build Bundle(s) / APK(s) > Build APK(s)** ক্লিক করলে `.apk` ফাইল তৈরি হয়ে যাবে (`android/app/build/outputs/apk/debug/app-debug.apk`)।

## XAMPP-এর জন্য গুরুত্বপূর্ণ
- Laravel প্রজেক্টটি `C:\\xampp\\htdocs\\`-এর ভেতরে থাকলে Apache-এর DocumentRoot/VirtualHost সঠিকভাবে Laravel-এর `public` ফোল্ডারে নির্দেশ করতে হবে।
- Apache port 80 হলে অ্যাপে Server URL দিন: `http://PC-IPv4`
- Apache port 8080 হলে দিন: `http://PC-IPv4:8080`
- অ্যাপ নিজে `/pos/terminal` যোগ করবে।
- ফোন ও PC একই Wi-Fi-তে থাকতে হবে; Windows Firewall-এ Apache-এর inbound access অনুমোদিত থাকতে হবে।
- `127.0.0.1` বা `localhost` ফোনে দেবেন না—এগুলো ফোনকেই নির্দেশ করে।
- নিরাপত্তার জন্য পাবলিক ইন্টারনেটে HTTP দিয়ে POS ব্যবহার করবেন না; প্রয়োজন হলে HTTPS ও উপযুক্ত authentication ব্যবহার করুন।
