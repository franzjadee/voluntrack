@section('no-layout', true)

@extends('layouts.user_layout')

@section('title', 'Terms & Conditions')

@push('styles')
<style>
.terms-container {
    max-width: 900px;
    margin: 3rem auto;
    background: #fff;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.terms-container h2 {
    font-weight: bold;
}

.terms-container h4 {
    margin-top: 1.5rem;
    font-weight: bold;
}
</style>
@endpush

@section('content')
<div class="terms-container">
    <h2>VolunTrack — Terms and Conditions</h2>
    <p><em>Last Updated: 11/20/2025</em></p>

    <h4>1. Purpose of the Service</h4>
    <p>
        VolunTrack is a volunteer management platform used to organize events,
        track attendance, and maintain volunteer records. The service is intended
        for registered users only.
    </p>

    <h4>2. User Responsibilities</h4>
    <p>By using VolunTrack, you agree to:</p>
    <ul>
        <li>Provide accurate and truthful information during registration.</li>
        <li>Keep your login credentials confidential.</li>
        <li>Use the platform only for lawful and appropriate purposes.</li>
        <li>Respect fellow users, administrators/event organizers.</li>
    </ul>

    <p>You agree <strong>not</strong> to:</p>
    <ul>
        <li>Create fake or duplicate accounts.</li>
        <li>Impersonate any person or misrepresent your identity.</li>
        <li>Tamper with attendance records or event data.</li>
        <li>Attempt to disrupt, hack, or misuse the system.</li>
    </ul>

    <h4>3. Information We Collect</h4>
    <p>VolunTrack may collect the following information:</p>
    <ul>
        <li>Full name</li>
        <li>Email address</li>
        <li>Address (optional)</li>
        <li>Phone number (optional)</li>
        <li>Location for event operations</li>
        <li>Attendance records and participation history</li>
        <li>Administrative notes such as ultimatums or warnings</li>
    </ul>

    <p>Your information is used only for volunteer coordination,
    event management, and system record maintenance.</p>

    <h4>4. Event Participation</h4>
    <ul>
        <li>Event assignments are managed by authorized administrators.</li>
        <li>Users are expected to attend assigned events unless they request cancellation.</li>
        <li>Attendance may impact volunteer status or administrative notes.</li>
    </ul>

    <h4>5. System Availability</h4>
    <p>
        We aim to provide continuous access to VolunTrack, but uninterrupted service
        cannot be guaranteed. We are not responsible for downtime, technical issues,
        or data loss caused by external factors.
    </p>

    <h4>6. Account Suspension or Removal</h4>
    <p>Accounts may be suspended or removed if users:</p>
    <ul>
        <li>Provide false or misleading information</li>
        <li>Misuse or abuse system features</li>
        <li>Fail to comply with attendance requirements</li>
        <li>Violate these Terms and Conditions</li>
    </ul>

    <h4>7. Changes to the Terms</h4>
    <p>
        VolunTrack may update these Terms at any time. Continued use of the platform
        indicates your acceptance of any changes.
    </p>

    <h4>8. Contact</h4>
    <p>
        For questions, issues, or concerns regarding these Terms, please contact
        your system administrator or organization support team.
    </p>
</div>
@endsection
