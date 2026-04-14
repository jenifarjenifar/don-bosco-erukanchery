@extends('frontend.layouts.subpage')

@section('title', 'School Rules & Regulations')

@section('content')

<div class="about-hero">
    <div class="container">
        <h1>🏫 School Rules & Regulations</h1>
        <p>Guidelines for a disciplined and conducive learning environment</p>
    </div>
</div>

<div class="rules-container">
    <div class="rules-card">
        <div class="rules-image">
            <img src="{{ asset('frontend/images/rules.webp') }}" alt="School Rules">
        </div>

        <div class="rules-content">
            <h2 class="section-title">School Rules & Regulations</h2>

            <ul class="rules-list">
                <li class="rule-item" style="animation-delay: 100ms;">
                    <i class="fas fa-thumbtack"></i> Carry almanac to school each day.
                </li>
                <li class="rule-item" style="animation-delay: 150ms;">
                    <i class="fas fa-bell"></i> Arrive at school before the bell rings.
                </li>
                <li class="rule-item" style="animation-delay: 200ms;">
                    <i class="fas fa-book"></i> Get books ready for the period after assembly or break.
                </li>
                <li class="rule-item" style="animation-delay: 250ms;">
                    <i class="fas fa-walking"></i> Change classrooms in silence and order.
                </li>
                <li class="rule-item" style="animation-delay: 300ms;">
                    <i class="fas fa-tshirt"></i> Be clean and neatly dressed.
                </li>
                <li class="rule-item" style="animation-delay: 350ms;">
                    <i class="fas fa-cut"></i> Get hair trimmed regularly (boys).
                </li>
                <li class="rule-item" style="animation-delay: 400ms;">
                    <i class="fas fa-volume-mute"></i> No shouting or whistling in the school building.
                </li>
                <li class="rule-item" style="animation-delay: 450ms;">
                    <i class="fas fa-hand-rock"></i> No throwing things at anyone.
                </li>
                <li class="rule-item" style="animation-delay: 500ms;">
                    <i class="fas fa-tools"></i> Take care of school property and report any damage.
                </li>
                <li class="rule-item" style="animation-delay: 550ms;">
                    <i class="fas fa-cut"></i> No sharp instruments allowed.
                </li>
                <li class="rule-item" style="animation-delay: 600ms;">
                    <i class="fas fa-book-open"></i> No unauthorized books or magazines.
                </li>
                <li class="rule-item" style="animation-delay: 650ms;">
                    <i class="fas fa-money-bill"></i> No lending or borrowing of money or articles.
                </li>
                <li class="rule-item" style="animation-delay: 700ms;">
                    <i class="fas fa-clock"></i> Wait for escorts and report delays to the office.
                </li>
                <li class="rule-item" style="animation-delay: 750ms;">
                    <i class="fas fa-user-times"></i> Suspension for unsatisfactory progress or harmful conduct.
                </li>
                <li class="rule-item" style="animation-delay: 800ms;">
                    <i class="fas fa-user-lock"></i> No visiting students or teachers without permission.
                </li>
                <li class="rule-item" style="animation-delay: 850ms;">
                    <i class="fas fa-signature"></i> Report cards to be signed by parents within two days.
                </li>
                <li class="rule-item" style="animation-delay: 900ms;">
                    <i class="fas fa-address-card"></i> Name and class marked on all belongings.
                </li>
                <li class="rule-item" style="animation-delay: 950ms;">
                    <i class="fas fa-times-circle"></i> No continuation after failing twice in the same class.
                </li>
                <li class="rule-item" style="animation-delay: 1000ms;">
                    <i class="fas fa-clipboard-check"></i> Latecomers, uniform defaulters, and incomplete homework
                    sent home.
                </li>
                <li class="rule-item" style="animation-delay: 1050ms;">
                    <i class="fas fa-language"></i> Converse only in English.
                </li>
                <li class="rule-item" style="animation-delay: 1100ms;">
                    <i class="fas fa-mobile-alt"></i> No mobile phones, expensive jewelry, or watches.
                </li>
                <li class="rule-item" style="animation-delay: 1150ms;">
                    <i class="fas fa-user-shield"></i> Maintain discipline, decency, and decorum.
                </li>
                <li class="rule-item" style="animation-delay: 1200ms;">
                    <i class="fas fa-sign-out-alt"></i> No leaving school premises without permission.
                </li>
                <li class="rule-item" style="animation-delay: 1250ms;">
                    <i class="fas fa-notes-medical"></i> No exemption from compulsory games or curricular activities
                    without medical certificate.
                </li>
                <li class="rule-item" style="animation-delay: 1300ms;">
                    <i class="fas fa-car"></i> No personal vehicles allowed.
                </li>
                <li class="rule-item" style="animation-delay: 1350ms;">
                    <i class="fas fa-virus"></i> Produce fitness certificate after returning from infectious or
                    contagious disease.
                </li>
                <li class="rule-item" style="animation-delay: 1400ms;">
                    <i class="fas fa-user-clock"></i> Students have to be regular and punctual to school.
                </li>
                <li class="rule-item" style="animation-delay: 1450ms;">
                    <i class="fas fa-calendar-check"></i> 75% attendance is compulsory for every student.
                </li>
                <li class="rule-item" style="animation-delay: 1500ms;">
                    <i class="fas fa-exclamation-circle"></i> If absent for > 6 days w/o application, name struck
                    off; re-admission per Principal's discretion.
                </li>
                <li class="rule-item" style="animation-delay: 1550ms;">
                    <i class="fas fa-exclamation-circle"></i> Do not send sick children to school without medical
                    clearance.
                </li>
            </ul>

            <div class="uniform-section">
                <h2 class="section-title">School Uniform Requirements</h2>

                <div class="uniform-image">
                    <img src="{{ asset('frontend/images/uniform.webp') }}" alt="School Uniform">
                </div>

                <table class="modern-uniform-table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Uniform</th>
                            <th>Shirt/Top</th>
                            <th>Pants/Skirt</th>
                            <th>Shoes</th>
                            <th>Socks</th>
                            <th>Neck Tie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td rowspan="2">Baby – U.K.G.</td>
                            <td>Boys</td>
                            <td>White shirt</td>
                            <td>Check shorts</td>
                            <td>Black shoes</td>
                            <td>Sky blue socks</td>
                            <td>N/A</td>
                        </tr>
                        <tr>
                            <td>Girls</td>
                            <td>White shirt</td>
                            <td>Check skirt</td>
                            <td>Black shoes</td>
                            <td>Sky blue socks</td>
                            <td>N/A</td>
                        </tr>
                        <tr>
                            <td rowspan="2">Class I Onwards</td>
                            <td>Boys</td>
                            <td>White shirt</td>
                            <td>Grey pants</td>
                            <td>Black shoes</td>
                            <td>Grey socks</td>
                            <td>Grey neck tie</td>
                        </tr>
                        <tr>
                            <td>Girls (Class I to Class VIII)</td>
                            <td>White shirt</td>
                            <td>Grey skirt</td>
                            <td>Black shoes</td>
                            <td>Grey socks</td>
                            <td>Grey neck tie</td>
                        </tr>
                        <tr>
                            <td>Girls (Class IX onwards)</td>
                            <td>Kurta</td>
                            <td>Grey</td>
                            <td>Salwar</td>
                            <td>Black shoes</td>
                            <td>Grey socks</td>
                            <td>N/A</td>
                        </tr>
                        <tr>
                            <td>Saturday</td>
                            <td>House uniform</td>
                            <td>N/A</td>
                            <td>N/A</td>
                            <td>White shoes</td>
                            <td>White socks</td>
                            <td>N/A</td>
                        </tr>
                    </tbody>
                </table>

                <div class="uniform-note">
                    <strong>Note:</strong> Tie/Belt as prescribed by the school. In winter prescribed Sweater and
                    blazer. The School Uniform is a discipline in itself and should be adhered to strictly.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection