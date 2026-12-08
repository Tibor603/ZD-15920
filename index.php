<!-- TSD-4RT | TP | 22.09.2026. -->
<?php include "parts/zaglavlje.php";?>

<main>

    <section class="hero">
        <div class="wrap">
            <div>
                <p class="eyebrow">Informacijska sigurnost</p>
                <h1>Napadač treba pronaći samo jedan propust. Mi ih tražimo sve.</h1>
                <p class="lede">Stražar je tim stručnjaka za kibernetičku sigurnost koji hrvatskim tvrtkama pomaže prepoznati ranjivosti prije nego što to netko drugi učini — kroz testiranje, nadzor i osposobljavanje zaposlenika.</p>
                <div class="hero-actions">
                    <a href="kontakt.html" class="btn">Zatražite procjenu rizika</a>
                    <a href="usluge.html" class="btn secondary">Pogledajte usluge</a>
                </div>
            </div>
            <div class="hero-panel">
                <dl>
                    <div>
                        <dt>120+</dt>
                        <dd>tvrtki oslanja se na naš nadzor i podršku</dd>
                    </div>
                    <div>
                        <dt>24/7</dt>
                        <dd>praćenje incidenata i odgovor na napade</dd>
                    </div>
                    <div>
                        <dt>&lt; 30 min</dt>
                        <dd>prosječno vrijeme prve reakcije tima</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    <section class="section-ink">
        <div class="wrap">
            <p class="eyebrow" style="color:#d9b25f;">Čime se bavimo</p>
            <h2>Sigurnost promatramo iz perspektive napadača</h2>
            <p class="lede" style="color:var(--text-on-ink-muted);">Tri stupa na kojima gradimo svaku suradnju — od prvog testiranja do dugoročnog nadzora sustava.</p>
            <div class="grid-3">
                <div class="card">
                    <p class="num">01</p>
                    <h3>Penetracijsko testiranje</h3>
                    <p style="color:var(--text-on-ink-muted);">Simuliramo stvarni napad na vaše sustave, aplikacije i mrežu te dokumentiramo svaki nađeni propust.</p>
                </div>
                <div class="card">
                    <p class="num">02</p>
                    <h3>Nadzor i odgovor na incidente</h3>
                    <p style="color:var(--text-on-ink-muted);">Naš SOC prati promet i upozorenja bez prekida te reagira čim se pojavi sumnjiva aktivnost.</p>
                </div>
                <div class="card">
                    <p class="num">03</p>
                    <h3>Edukacija zaposlenika</h3>
                    <p style="color:var(--text-on-ink-muted);">Najveći broj upada počinje s ljudskom greškom — radionicama i simulacijama smanjujemo taj rizik.</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="wrap">
            <div class="hero" style="padding:0;">
                <div class="wrap" style="padding:0;">
                    <div>
                        <p class="eyebrow">Zašto Stražar</p>
                        <h2>Struka bez marketinških obećanja</h2>
                        <p>Ne prodajemo strah niti gotova rješenja s police. Svaka procjena kreće od vašeg sustava, vaše industrije i stvarnih prijetnji s kojima se suočavate. Izvještaje pišemo jasno, bez žargona koji skriva ono što je zapravo pronađeno.</p>
                        <p>Radimo s bankama, e-trgovinama, proizvodnim tvrtkama i javnim ustanovama — svugdje gdje curenje podataka nosi stvarnu cijenu.</p>
                        <a href="tim.html" class="btn secondary">Upoznajte naš tim</a>
                    </div>
                    <div class="hero-panel">
                        <h3 style="margin-bottom:14px;">Certifikati i standardi</h3>
                        <p style="color:var(--text-muted);margin-bottom:0;">OSCP, CISSP, CEH i ISO 27001 vodilje su prema kojima gradimo svaku metodologiju testiranja i izvještavanja.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-teal">
        <div class="wrap">
            <div class="newsletter">
                <div>
                    <p class="eyebrow" style="color:#cfe3de;">Obavijesti o napadima</p>
                    <h2>Prve saznajte kad se pojavi nova prijetnja</h2>
                    <p style="color:var(--text-on-ink-muted);">Jednom tjedno šaljemo pregled novih ranjivosti, aktivnih kampanja napada i preporuka za zaštitu — kratko i bez panike.</p>
                </div>
                <div>
                    <form class="newsletter-form" action="#" method="post">
                        <label for="hero-newsletter-email" style="display:none;">Email adresa</label>
                        <input type="email" id="hero-newsletter-email" name="email" placeholder="vas@email.com" required>
                        <button type="submit" class="btn on-ink">Prijavi me</button>
                    </form>
                    <p class="newsletter-fine">Odjava je moguća u svakom trenutku. Pogledajte našu <a href="privatnost.html" style="text-decoration:underline;">politiku privatnosti</a>.</p>
                </div>
            </div>
        </div>
    </section>
    <?php
$recenzije = [
    ["ime" => "Ana Horvat", "tekst" => "Izuzetno profesionalna usluga i brza podrška.", "ocjena" => 5],
    ["ime" => "Marko Kovač", "tekst" => "Sve preporuke, vrlo pouzdano održavanje.", "ocjena" => 4],
    ["ime" => "Ivana Marić", "tekst" => "Jako zadovoljna cjelokupnom suradnjom.", "ocjena" => 5]
];

foreach ($recenzije as $r) {
    echo "<div class='recenzija'>";
    echo "<h3>" . $r['ime'] . "</h3>";
    echo "<p>" . $r['tekst'] . "</p>";
    echo "<p>Ocjena: ";
    
    // Petlja za ispis zvjezdica (1 do 5)
    for ($j = 1; $j <= 5; $j++) {
        if ($j <= $r['ocjena']) {
            echo "★";
        } else {
            echo "☆";
        }
    }
    
    echo "</p></div>";
}
?>
</main>
<?php include "parts/podnozje.php";?>
