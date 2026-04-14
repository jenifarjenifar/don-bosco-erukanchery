@extends('frontend.layouts.subpage')

@section('title', 'Our Dedicated Staff')

@section('content')

<div class="about-hero">
        <div class="container">
            <h1>🏫 Our Dedicated Staff</h1>
            <p>Meet our experienced and passionate educators</p>
        </div>
    </div>

    <div class="afx ake">
        <div role="main" class="aem">
            <section class="about-section">
                <div class="staff-image-container">
                    <div class="staff-image-overlay"></div>
                    <img src="{{ asset('frontend/images/staff.webp') }}" alt="Staff" class="staff-main-img">
                </div>
                <div class="about-box">
                    <div class="staff-accordion-container">
                        <!-- Kindergarten Staff Accordion -->
                        <div class="staff-accordion-item">
                            <div class="staff-accordion-header" data-accordion="kindergarten">
                                <h2 class="staff-accordion-title">
                                    <span class="accordion-icon">👶</span>
                                    Our Kindergarten Staff
                                    <span class="accordion-arrow">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </h2>
                            </div>
                            <div class="staff-accordion-content" id="kindergarten">
                                <div class="staff-table-container">
                                    @if($kindergartenStaff->count() > 0)
                                        <table class="staff-table">
                                            <thead>
                                                <tr>
                                                    <th class="staff-table-sno">S.No</th>
                                                    <th class="staff-table-photo">Photo</th>
                                                    <th class="staff-table-name">Name</th>
                                                    <th class="staff-table-designation">Designation</th>
                                                    <th class="staff-table-qualification">Qualification</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($kindergartenStaff as $index => $staff)
                                                    <tr>
                                                        <td class="staff-table-sno">{{ $index + 1 }}</td>
                                                        <td class="staff-table-photo">
                                                            @if(!empty($staff->image) && is_array($staff->image) && count($staff->image) > 0)
                                                                <img src="{{ asset('storage/' . $staff->image[0]) }}" alt="{{ $staff->name }}" class="staff-table-img">
                                                            @else
                                                                <img src="{{ asset('frontend/images/default-staff.jpg') }}" alt="{{ $staff->name }}" class="staff-table-img">
                                                            @endif
                                                        </td>
                                                        <td class="staff-table-name">{{ $staff->name }}</td>
                                                        <td class="staff-table-designation">{{ $staff->designation }}</td>
                                                        <td class="staff-table-qualification">{{ $staff->qualification ?? 'N/A' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="text-center p-4">
                                            <p class="text-muted">No kindergarten staff members available at the moment.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- School Section Staff Accordion -->
                        <div class="staff-accordion-item">
                            <div class="staff-accordion-header" data-accordion="school-section">
                                <h2 class="staff-accordion-title">
                                    <span class="accordion-icon">📚</span>
                                    Our School Section Staff
                                    <span class="accordion-arrow">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </h2>
                            </div>
                            <div class="staff-accordion-content" id="school-section">
                                <div class="staff-table-container">
                                    @if($schoolSectionStaff->count() > 0)
                                        <table class="staff-table">
                                            <thead>
                                                <tr>
                                                    <th class="staff-table-sno">S.No</th>
                                                    <th class="staff-table-photo">Photo</th>
                                                    <th class="staff-table-name">Name</th>
                                                    <th class="staff-table-designation">Designation</th>
                                                    <th class="staff-table-qualification">Qualification</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($schoolSectionStaff as $index => $staff)
                                                    <tr>
                                                        <td class="staff-table-sno">{{ $index + 1 }}</td>
                                                        <td class="staff-table-photo">
                                                            @if(!empty($staff->image) && is_array($staff->image) && count($staff->image) > 0)
                                                                <img src="{{ asset('storage/' . $staff->image[0]) }}" alt="{{ $staff->name }}" class="staff-table-img">
                                                            @else
                                                                <img src="{{ asset('frontend/images/default-staff.jpg') }}" alt="{{ $staff->name }}" class="staff-table-img">
                                                            @endif
                                                        </td>
                                                        <td class="staff-table-name">{{ $staff->name }}</td>
                                                        <td class="staff-table-designation">{{ $staff->designation }}</td>
                                                        <td class="staff-table-qualification">{{ $staff->qualification ?? 'N/A' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="text-center p-4">
                                            <p class="text-muted">No school section staff members available at the moment.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Office Staff Accordion -->
                        <div class="staff-accordion-item">
                            <div class="staff-accordion-header" data-accordion="office">
                                <h2 class="staff-accordion-title">
                                    <span class="accordion-icon">💼</span>
                                    Our Office Staff
                                    <span class="accordion-arrow">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </h2>
                            </div>
                            <div class="staff-accordion-content" id="office">
                                <div class="staff-table-container">
                                    @if($officeStaff->count() > 0)
                                        <table class="staff-table">
                                            <thead>
                                                <tr>
                                                    <th class="staff-table-sno">S.No</th>
                                                    <th class="staff-table-photo">Photo</th>
                                                    <th class="staff-table-name">Name</th>
                                                    <th class="staff-table-designation">Designation</th>
                                                    <th class="staff-table-qualification">Qualification</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($officeStaff as $index => $staff)
                                                    <tr>
                                                        <td class="staff-table-sno">{{ $index + 1 }}</td>
                                                        <td class="staff-table-photo">
                                                            @if(!empty($staff->image) && is_array($staff->image) && count($staff->image) > 0)
                                                                <img src="{{ asset('storage/' . $staff->image[0]) }}" alt="{{ $staff->name }}" class="staff-table-img">
                                                            @else
                                                                <img src="{{ asset('frontend/images/default-staff.jpg') }}" alt="{{ $staff->name }}" class="staff-table-img">
                                                            @endif
                                                        </td>
                                                        <td class="staff-table-name">{{ $staff->name }}</td>
                                                        <td class="staff-table-designation">{{ $staff->designation }}</td>
                                                        <td class="staff-table-qualification">{{ $staff->qualification ?? 'N/A' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="text-center p-4">
                                            <p class="text-muted">No office staff members available at the moment.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Helping Staff Accordion -->
                        <div class="staff-accordion-item">
                            <div class="staff-accordion-header" data-accordion="helping">
                                <h2 class="staff-accordion-title">
                                    <span class="accordion-icon">🤝</span>
                                    Our Helping Staff
                                    <span class="accordion-arrow">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </h2>
                            </div>
                            <div class="staff-accordion-content" id="helping">
                                <div class="staff-table-container">
                                    @if($helpingStaff->count() > 0)
                                        <table class="staff-table">
                                            <thead>
                                                <tr>
                                                    <th class="staff-table-sno">S.No</th>
                                                    <th class="staff-table-photo">Photo</th>
                                                    <th class="staff-table-name">Name</th>
                                                    <th class="staff-table-designation">Designation</th>
                                                    <th class="staff-table-qualification">Qualification</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($helpingStaff as $index => $staff)
                                                    <tr>
                                                        <td class="staff-table-sno">{{ $index + 1 }}</td>
                                                        <td class="staff-table-photo">
                                                            @if(!empty($staff->image) && is_array($staff->image) && count($staff->image) > 0)
                                                                <img src="{{ asset('storage/' . $staff->image[0]) }}" alt="{{ $staff->name }}" class="staff-table-img">
                                                            @else
                                                                <img src="{{ asset('frontend/images/default-staff.jpg') }}" alt="{{ $staff->name }}" class="staff-table-img">
                                                            @endif
                                                        </td>
                                                        <td class="staff-table-name">{{ $staff->name }}</td>
                                                        <td class="staff-table-designation">{{ $staff->designation }}</td>
                                                        <td class="staff-table-qualification">{{ $staff->qualification ?? 'N/A' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        <div class="text-center p-4">
                                            <p class="text-muted">No helping staff members available at the moment.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

@endsection

@section('scripts')
<style>
    /* Custom Staff Accordion Styles */
    .staff-accordion-container {
        width: 100%;
        margin-top: 20px;
    }

    .staff-accordion-item {
        margin-bottom: 20px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        background: #fff;
        transition: all 0.3s ease;
    }

    .staff-accordion-item:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .staff-accordion-header {
        background: linear-gradient(135deg, #005183 0%, #003d5c 100%);
        cursor: pointer;
        padding: 20px 25px;
        transition: all 0.3s ease;
        position: relative;
        user-select: none;
    }

    .staff-accordion-header:hover {
        background: linear-gradient(135deg, #0066a3 0%, #004d73 100%);
    }

    .staff-accordion-header.active {
        background: linear-gradient(135deg, #0066a3 0%, #004d73 100%);
    }

    .staff-accordion-title {
        margin: 0;
        color: #fff;
        font-size: 22px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }

    .accordion-icon {
        margin-right: 12px;
        font-size: 24px;
    }

    .accordion-arrow {
        transition: transform 0.3s ease;
        font-size: 18px;
        color: #fff;
    }

    .staff-accordion-header.active .accordion-arrow {
        transform: rotate(180deg);
    }

    .staff-accordion-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease-out, padding 0.4s ease-out;
        padding: 0 25px;
        background: #f8f9fa;
    }

    .staff-accordion-content.active {
        max-height: 5000px;
        padding: 30px 25px;
    }

    /* Custom Staff Table Styles */
    .staff-table-container {
        width: 100%;
        overflow-x: auto;
        margin-top: 10px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .staff-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        font-size: 15px;
        min-width: 800px;
    }

    .staff-table thead {
        background: linear-gradient(135deg, #005183 0%, #003d5c 100%);
        color: #fff;
    }

    .staff-table thead th {
        padding: 15px 12px;
        text-align: left;
        font-weight: 600;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .staff-table thead th:first-child {
        border-top-left-radius: 8px;
    }

    .staff-table thead th:last-child {
        border-top-right-radius: 8px;
    }

    .staff-table tbody tr {
        border-bottom: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .staff-table tbody tr:last-child {
        border-bottom: none;
    }

    .staff-table tbody tr:hover {
        background-color: #f8f9fa;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(0, 81, 131, 0.1);
    }

    .staff-table tbody td {
        padding: 15px 12px;
        vertical-align: middle;
        color: #333;
    }

    .staff-table-sno {
        width: 60px;
        text-align: center;
        font-weight: 600;
        color: #005183;
    }

    .staff-table-photo {
        width: 100px;
        text-align: center;
        padding: 10px !important;
    }

    .staff-table-img {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #005183;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .staff-table tbody tr:hover .staff-table-img {
        transform: scale(1.1);
        border-color: #0066a3;
        box-shadow: 0 4px 12px rgba(0, 81, 131, 0.3);
    }

    .staff-table-name {
        font-weight: 600;
        color: #212529;
        font-size: 16px;
    }

    .staff-table-designation {
        color: #005183;
        font-weight: 500;
        font-style: italic;
    }

    .staff-table-qualification {
        color: #6c757d;
        font-size: 14px;
    }

    .staff-table-container .text-center {
        padding: 40px 20px;
    }

    .staff-table-container .text-muted {
        color: #6c757d;
        font-size: 16px;
        font-style: italic;
    }

    @media (max-width: 768px) {
        .staff-accordion-title {
            font-size: 18px;
        }

        .accordion-icon {
            font-size: 20px;
            margin-right: 8px;
        }

        .staff-accordion-header {
            padding: 15px 20px;
        }

        .staff-accordion-content.active {
            padding: 20px 15px;
        }

        .staff-table-container {
            margin: 0 -15px;
            border-radius: 0;
        }

        .staff-table {
            font-size: 13px;
            min-width: 700px;
        }

        .staff-table thead th {
            padding: 12px 8px;
            font-size: 13px;
        }

        .staff-table tbody td {
            padding: 12px 8px;
        }

        .staff-table-img {
            width: 50px;
            height: 50px;
        }

        .staff-table-name {
            font-size: 14px;
        }

        .staff-table-designation {
            font-size: 13px;
        }

        .staff-table-qualification {
            font-size: 12px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const accordionHeaders = document.querySelectorAll('.staff-accordion-header');
        
        accordionHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const targetId = this.getAttribute('data-accordion');
                const content = document.getElementById(targetId);
                const isActive = this.classList.contains('active');
                
                // Close all accordions
                accordionHeaders.forEach(h => {
                    h.classList.remove('active');
                    const id = h.getAttribute('data-accordion');
                    document.getElementById(id).classList.remove('active');
                });
                
                // Open clicked accordion if it wasn't active
                if (!isActive) {
                    this.classList.add('active');
                    content.classList.add('active');
                }
            });
        });
    });
</script>
@endsection