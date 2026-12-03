# Guide d'encodage des puces NFC (NTAG213 / NTAG215)

## 1. Choix de la puce NFC
- **NTAG213 (144 octets utiles)** ou **NTAG215 (504 octets utiles)** : compatibles à 100 % avec iPhone (iOS 13+) et Android sans aucune application tierce.
- Une URL du type `https://votre-domaine.tn/c/karim-ben-ali-1001?s=nfc` pèse environ **55 octets**, ce qui tient largement dans une puce NTAG213.

## 2. Préparation des URLs
1. Connectez-vous à l'espace entreprise (`/admin/employees`).
2. Cliquez sur **CSV URLs NFC** (`/admin/nfc-urls/export-csv`).
3. Le fichier CSV contient pour chaque employé la colonne **`URL NFC (à encoder)`** :
   - Format : `https://votre-domaine.tn/c/{slug}?s=nfc`
   - Le paramètre `?s=nfc` permet de comptabiliser séparément les passages NFC et les scans QR code dans les statistiques.

## 3. Procédure d'encodage
### Option A — Smartphone (NFC Tools / NXP TagWriter)
1. Ouvrez **NFC Tools** → **Écrire** → **Ajouter un enregistrement** → **URL / URI**.
2. Collez l'URL exacte `https://votre-domaine.tn/c/{slug}?s=nfc` (en `https://`).
3. Appuyez sur **Écrire** et approchez la carte PVC de l'antenne NFC du téléphone.

### Option B — Encodeur USB de bureau (ex. ACR122U) pour les lots de 20+ cartes
- Utilisez un logiciel d'encodage en masse (ex. GoToTags ou script PC/SC) alimenté directement par le fichier `nfc-urls.csv`.

## 4. Test avant verrouillage
**Toujours tester la carte fraîchement encodée sur un iPhone et un Android** avant de la verrouiller :
- Vérifier que la notification s'ouvre directement sur le navigateur.
- Vérifier que le nom de l'employé correspond bien à la carte imprimée.

## 5. Verrouillage en écriture (Protection)
Une fois validée, **verrouillez la puce** pour empêcher qu'un tiers ne réécrive une autre URL dessus :
- **Verrouillage par mot de passe (recommandé)** : protège la carte tout en vous permettant de la réattribuer si l'employé quitte l'entreprise.
- **Verrouillage permanent (Lock Tag)** : irréversible — à n'utiliser que si le client exige des cartes définitivement figées.
