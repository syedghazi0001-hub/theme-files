# Elementor aur purane theme folders saaf karne ka safe click-by-click tareeqa

## Pehle yeh samajh lein

Aapke screenshots mein browser address `aspire.local` hai; is liye Collection Centres cards Home page ke andar nazar aa rahe hain. WordPress mein theme ZIP delete karne se Elementor ka saved page content delete nahi hota. Elementor page sections database mein `_elementor_data` ke taur par rehte hain; purane saved templates/Theme Builder templates bhi alag rehte hain. Isi wajah se purana theme folder na hone ke bawajood purane sections dikh sakte hain.

0.13.96 ka installer Home par purane branch-card blocks/map embeds ko normalize karta hai. 0.13.97 ka direct fix Elementor ke rendered map ko pehchanta hai, is liye page template end par doosra fallback map nahi lagata. Collection Centres ka alag archive/page, branch records, review records aur unrelated Home sections nahi delete hote. Purana white Aspire/content slide bhi replace nahi hona chahiye.

## A. Install se pehle backup — isay skip na karein

1. WordPress mein **Dashboard → Tools → Export** se content XML export kar lein. Yeh database/file backup ka substitute nahi hai.
2. Hosting/File Manager ya LocalWP se **full database + `wp-content` files** ka backup lein. LocalWP ho to site ko Stop kar ke **Export** karein, ya Local site folder ki copy banayein.
3. Backup ka naam/date note kar lein. Jab tak naya Home check na ho, backup delete na karein.

## B. Theme update install karein

1. **Dashboard → Appearance → Themes** kholein.
2. Active Aspire theme ka card khol kar version note karein. Update ke baad isi active theme ka version **0.13.97** dikhna chahiye.
3. **Appearance → Themes → Add New Theme → Upload Theme → Choose File** par click karein; `aspire-theme-0.13.97-map-heading-hero.zip` select karein; **Install Now** dabayein.
4. Agar WordPress **Replace current with uploaded** pooche, backup verify karke isi option ko confirm karein. Naya folder alag naam se install na karein, warna purana theme active reh sakta hai.
5. **Appearance → Themes** par wapas ja kar Aspire theme card/Theme Details mein version **0.13.97** active check karein (display name “Aspire Theme V39” ho sakta hai). Sirf ZIP upload hona kafi nahi; active version bhi confirm karein.

## C. Home migration/version check

1. **Appearance → Aspire Theme Status** kholein.
2. Theme version **0.13.97** honi chahiye. Installer revision **0.13.96** ho to yeh expected hai—0.13.97 ka duplicate-map fix template-level hai, is ke liye rebuild zaroori nahi.
3. Agar installer revision **0.13.96 se purani** ho, pehli admin visit migration chala sakti hai. Status update na ho tabhi **Rebuild pages** ek martaba dabayein; backup ke baghair rebuild na karein.

## D. Elementor mein Home verify karein

1. **Pages → All Pages → Home → Edit with Elementor** kholein. Agar “Home” naam ki page ek se zyada ho, **Settings → Reading → Your homepage displays** mein jo page Homepage selected hai, usi ko edit karein.
2. Elementor ke **Navigator** (layers/list icon) mein `Aspire Branch Map` search karein. Home par ek hi map hona chahiye; woh Accreditations ke baad aur “What Our Patients Say” se pehle ho.
3. Home par `Aspire Record Grid` ka Record type `Collection centres` wala purana shelf nahi hona chahiye. Agar raw HTML/shortcode section ab bhi dikh raha ho, backup ke baad sirf us Home section ko Navigator se delete karein—**Collection Centres archive/page ko delete na karein**.
4. White Aspire/Why section ya doosre Home content ko delete na karein. 0.13.97 upgrade unhen replace nahi karna chahiye.

## E. Reviews ke video link ko Elementor se edit karein

1. Elementor Navigator mein `Aspire Record Grid` jiska **Record type = Patient reviews** hai, us par click karein.
2. **Content → Record type** mein `Patient reviews` rakhein; **Layout** ko `Carousel` rakhein.
3. **Patient video / social link** mein YouTube/Vimeo/Instagram/TikTok ya direct video ka URL daalein. YouTube/Vimeo supported format mein embed honge; doosre social URLs “Watch” link ke roop mein nayi tab mein khulenge.
4. **Video title** edit karein. **Auto-scroll reviews** on/off kar sakte hain.
5. **Update** dabayein. Agar panel mein ye controls nahi dikhte, pehle active theme version 0.13.97 aur Elementor plugin active confirm karein; duplicate review section add na karein.

## F. CSS/cache refresh aur final check

1. **Elementor → Tools → General → Regenerate CSS & Data** (kuch versions mein button ka naam **Clear Files & Data** ho sakta hai) dabayein.
2. **Settings → Permalinks → Save Changes** dabayein; permalink structure ko badalne ki zaroorat nahi.
3. Home ko front end par khol kar `Ctrl + F5` karein, ya private/incognito window mein dekhein.
4. Check karein: white Aspire slide wahi hai, section headings centered/italic aur typed effect ke saath hain, cursor nahi dikh raha, hero buttons ka text white hai, Home par map sirf ek martaba hai, aur Collection Centres page/archive ab bhi branches dikhati hai.

## G. Purane theme ko delete karte waqt “available nahi” ka error

- **Active theme ko WordPress dashboard se delete nahi kiya ja sakta.** Pehle Appearance → Themes mein doosra temporary theme activate karna padta hai; is se site ka look temporarily badal sakta hai, is liye maintenance window/staging aur backup ke baghair na karein.
- Inactive installed theme: **Appearance → Themes → theme card → Theme Details → Delete**. Aspire 0.13.97 active theme ko delete na karein.
- Agar theme card “broken/missing” ho ya delete button kehta ho theme available nahi, mumkin hai database/theme list purane folder ko refer kar rahi ho ya files missing hon. Database se theme rows manually delete na karein. Hosting File Manager mein `wp-content/themes/` khol kar folder names verify karein; pehle confirm karein ke current active Aspire folder ka naam kaunsa hai. Purane folders ko sirf backup ke baad remove karein.
- Purane themes ke saved Elementor blocks **theme folders mein nahi**; woh WordPress database mein hain. Sirf old theme folder delete karna unhen nahi hatata.
- Agar Elementor templates se purana header/footer ya section aa raha ho, **Templates → Theme Builder** aur **Templates → Saved Templates** inspect karein. Display Conditions check kiye baghair templates ko bulk-delete na karein.

## Agar ab bhi purana layout nazar aaye

Home page ka Elementor Navigator aur **Appearance → Aspire Theme Status** ka screenshot bhejein. Page ko bulk-reset na karein: pehle confirm karenge ke front page ka sahi page ID, active theme version aur installer revision kya hai.
