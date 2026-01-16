<x-app-layout>
    <main class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-8">Datenschutzerklärung (DSGVO)</h1>

            <div class="bg-white rounded-lg shadow p-8 prose prose-lg max-w-none">
                <h2>1. Verantwortlicher</h2>
                <p>Santos Facility Management UG<br>
                E-Mail: info@santos-facility.de<br>
                Telefon: +49 (0) XXX XXXXXXX</p>

                <h2>2. Erhobene Daten</h2>
                <p>Wir erheben die folgenden personenbezogenen Daten:</p>
                <ul>
                    <li>Name und Kontaktinformationen (E-Mail, Telefon)</li>
                    <li>Unternehmensinformationen</li>
                    <li>Serviceabfragen und Beschreibungen</li>
                    <li>IP-Adresse (automatisch erfasst)</li>
                </ul>

                <h2>3. Zweck der Datenverarbeitung</h2>
                <p>Ihre Daten werden ausschließlich zur Bearbeitung Ihrer Anfragen, Rechnungsstellung und zur Verbesserung unserer Dienstleistungen verwendet. Wir geben Ihre Daten nicht an Dritte weiter, außer wenn dies gesetzlich erforderlich ist.</p>

                <h2>4. Rechtsgrundlage</h2>
                <p>Die Verarbeitung erfolgt auf Grundlage Ihrer ausdrücklichen Einwilligung (Art. 6 Abs. 1 lit. a DSGVO) und unserer berechtigten Interessen (Art. 6 Abs. 1 lit. f DSGVO).</p>

                <h2>5. Speicherdauer</h2>
                <p>Ihre Daten werden solange gespeichert, wie dies zur Erfüllung unserer Dienstleistungen erforderlich ist. Nach Abschluss werden Ihre Daten gemäß geltender Aufbewahrungsvorschriften gelöscht.</p>

                <h2>6. Ihre Rechte</h2>
                <p>Sie haben das Recht auf:</p>
                <ul>
                    <li>Auskunft über Ihre gespeicherten Daten</li>
                    <li>Berichtigung falscher Daten</li>
                    <li>Löschung Ihrer Daten</li>
                    <li>Einschränkung der Datenverarbeitung</li>
                    <li>Widerspruch gegen die Verarbeitung</li>
                    <li>Datenportabilität</li>
                </ul>

                <h2>7. Sicherheit</h2>
                <p>Wir implementieren technische und organisatorische Maßnahmen zum Schutz Ihrer Daten gegen unbefugten Zugriff, Verlust und Missbrauch.</p>

                <h2>8. Cookies</h2>
                <p>Diese Website nutzt Cookies zur Verbesserung der Benutzerfreundlichkeit. Sie können Cookies in Ihren Browsereinstellungen deaktivieren.</p>

                <h2>9. Kontakt Datenschutz</h2>
                <p>Wenn Sie Fragen zum Datenschutz haben, kontaktieren Sie uns unter datenschutz@santos-facility.de</p>

                <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-sm text-gray-600">Letzte Aktualisierung: {{ now()->format('d.m.Y') }}</p>
                </div>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('home') }}" class="text-blue-600 hover:underline font-medium">← Zurück zur Homepage</a>
            </div>
        </div>
    </main>
</x-app-layout>
