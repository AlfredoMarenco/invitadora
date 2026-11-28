---
name: digital-pass-wallet-checkin
description: >-
  Use this skill when working on digital guest passes (DigitalPassCard.tsx,
  PublicPassController.php), Google Wallet integration (GoogleWalletService.php),
  or the QR reception check-in scanner (CheckInManager.tsx, CheckInController.php).
---

# Digital Pass, Google Wallet & Check-In (`Kevin`)

## 1. Pases Digitales & Google Wallet
- `app/Services/GoogleWalletService.php` genera el JWT y la estructura del pase para Google Wallet.
- Verificar siempre que los colores hexadecimales, títulos y URLs de imágenes de portada (`heroImage` / `logo`) sean HTTPS válidos en producción para que Google Wallet los renderice correctamente.
- En frontend, `resources/js/components/DigitalPassCard.tsx` renderiza el pase digital con QR usando `qrcode.react`.

## 2. Recepción y Escáner QR (`CheckInManager`)
- `resources/js/pages/Admin/CheckInManager.tsx` utiliza `html5-qrcode` para escanear pases en la entrada del evento.
- `app/Http/Controllers/Admin/CheckInController.php` debe validar que el código pertenezca a la boda activa, registrar el check-in y prevenir registros duplicados accidentales devolviendo feedback claro al staff.
