@extends('layouts.app')

@section('title', 'إدارة المستخدمين - CyberDNA')

@section('content')
<style>
    /* ===== الأنماط الأساسية ===== */
    .users-page {
        background: linear-gradient(135deg, #f8f9fc 0%, #eef1f5 100%);
        padding: 20px 0 40px;
        min-height: 80vh;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }
    .page-header h2 {
        font-size: 28px;
        font-weight: 800;
        color: #2d2d2d;
        margin: 0;
    }
    .page-header h2 i {
        color: #c0392b;
    }
    .page-header p {
        color: #888;
        margin: 0;
        font-size: 14px;
    }

    /* ===== بطاقات الإحصائيات ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 25px;
    }
    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        text-align: center;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.06);
    }
    .stat-card .number {
        font-size: 28px;
        font-weight: 900;
    }
    .stat-card .label {
        font-size: 13px;
        color: #999;
        margin-top: 2px;
    }

    /* ===== جدول المستخدمين ===== */
    .table-wrapper {
        background: #fff;
        border-radius: 18px;
        padding: 20px 22px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
    }
    .table-wrapper .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .table-wrapper .table-header h5 {
        font-weight: 700;
        color: #2d2d2d;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .table-wrapper .table-header h5 i {
        color: #c0392b;
    }
    .table-wrapper .table-header .count {
        font-size: 13px;
        color: #999;
        font-weight: 400;
    }

    .table-wrapper table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }
    .table-wrapper thead th {
        padding: 12px 10px;
        text-align: right;
        border-bottom: 2px solid rgba(0,0,0,0.04);
        font-weight: 700;
        color: #888;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table-wrapper tbody td {
        padding: 12px 10px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        color: #555;
        vertical-align: middle;
    }
    .table-wrapper tbody tr {
        transition: all 0.3s ease;
        animation: fadeInUp 0.4s ease both;
        cursor: pointer;
    }
    .table-wrapper tbody tr:hover {
        background: rgba(192,57,43,0.02);
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ===== خلية المستخدم ===== */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .user-cell .avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        flex-shrink: 0;
        color: #fff;
    }
    .user-cell .avatar.admin { background: linear-gradient(135deg, #c0392b, #e74c3c); }
    .user-cell .avatar.employee { background: linear-gradient(135deg, #2980b9, #3498db); }
    .user-cell .avatar.user { background: linear-gradient(135deg, #27ae60, #2ecc71); }
    .user-cell .info .name { font-weight: 600; color: #2d2d2d; }
    .user-cell .info .email { font-size: 12px; color: #aaa; }

    /* ===== البادجات ===== */
    .badge-role {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-role.admin { background: rgba(192,57,43,0.08); color: #c0392b; }
    .badge-role.employee { background: rgba(41,128,185,0.08); color: #2980b9; }
    .badge-role.user { background: rgba(39,174,96,0.08); color: #27ae60; }

    .badge-security {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-security.high { background: rgba(39,174,96,0.08); color: #27ae60; }
    .badge-security.medium { background: rgba(243,156,18,0.08); color: #f39c12; }
    .badge-security.low { background: rgba(231,76,60,0.08); color: #e74c3c; }

    /* ===== Trust Score ===== */
    .trust-score {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 12px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
    }
    .trust-score.high { background: rgba(39,174,96,0.08); color: #27ae60; }
    .trust-score.medium { background: rgba(243,156,18,0.08); color: #f39c12; }
    .trust-score.low { background: rgba(230,126,34,0.08); color: #e67e22; }
    .trust-score.critical { background: rgba(231,76,60,0.08); color: #e74c3c; }

    /* ===== أزرار الإجراءات ===== */
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #e8e4e0;
        background: transparent;
        color: #888;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
    }
    .btn-action:hover {
        border-color: #c0392b;
        color: #c0392b;
        background: rgba(192,57,43,0.04);
        transform: translateY(-1px);
    }
    .btn-action.danger:hover {
        border-color: #e74c3c;
        color: #e74c3c;
        background: rgba(231,76,60,0.04);
    }
    .btn-action.primary:hover {
        border-color: #3498db;
        color: #3498db;
        background: rgba(52,152,219,0.04);
    }

    /* ===== مودال تفاصيل المستخدم ===== */
    .user-modal .modal-content {
        border-radius: 20px;
        border: none;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
    }
    .user-modal .modal-header {
        background: linear-gradient(135deg, #1a1a2e, #16213e);
        color: #fff;
        border: none;
        padding: 20px 25px;
    }
    .user-modal .modal-header .btn-close {
        filter: invert(1);
    }
    .user-modal .modal-body {
        padding: 25px;
        max-height: 70vh;
        overflow-y: auto;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    .detail-row .label {
        color: #888;
        font-size: 13px;
    }
    .detail-row .value {
        font-weight: 600;
        color: #2d2d2d;
    }

    .activity-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        font-size: 13px;
    }
    .activity-item .action {
        font-weight: 500;
        color: #2d2d2d;
    }
    .activity-item .time {
        color: #aaa;
        font-size: 12px;
    }

    .empty-state {
        text-align: center;
        padding: 40px 0;
        color: #aaa;
    }
    .empty-state .icon { font-size: 48px; opacity: 0.2; margin-bottom: 10px; }

    .loading-spinner {
        display: inline-block;
        width: 40px;
        height: 40px;
        border: 4px solid #eee;
        border-top: 4px solid #c0392b;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* ===== Responsive ===== */
    @media (max-width: 992px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .page-header h2 { font-size: 22px; }
        .stats-grid { grid-template-columns: 1fr; }
        .table-wrapper { padding: 12px; }
        .table-wrapper table { font-size: 12px; }
        .table-wrapper thead th, .table-wrapper tbody td { padding: 8px 6px; }
        .user-cell .avatar { width: 30px; height: 30px; font-size: 11px; }
        .btn-action { font-size: 10px; padding: 3px 10px; }
    }
    @media (max-width: 576px) {
        .table-wrapper { overflow-x: auto; }
        .table-wrapper table { min-width: 600px; }
    }
</style>

<div class="users-page">
    <div class="container">

        {{-- ===== الهيدر ===== --}}
        <div class="page-header" data-aos="fade-up">
            <div>
                <h2><i class="fas fa-users me-2"></i> إدارة المستخدمين</h2>
                <p><i class="fas fa-shield-alt me-1" style="color: #c0392b;"></i> عرض وإدارة جميع المستخدمين مع تحليلات الأمان</p>
            </div>
            <div>
                <span style="font-size: 13px; color: #aaa;">
                    <i class="fas fa-clock me-1"></i>
                    آخر تحديث: {{ now()->format('H:i:s') }}
                </span>
            </div>
        </div>

        {{-- ===== الإحصائيات ===== --}}
        <div class="stats-grid" data-aos="fade-up" data-aos-delay="50">
            <div class="stat-card">
                <div class="number" style="color: #3498db;">{{ $users->total() }}</div>
                <div class="label"><i class="fas fa-users me-1"></i> إجمالي المستخدمين</div>
            </div>
            <div class="stat-card">
                <div class="number" style="color: #c0392b;">{{ $users->where('role', 'admin')->count() }}</div>
                <div class="label"><i class="fas fa-crown me-1"></i> الأدمن</div>
            </div>
            <div class="stat-card">
                <div class="number" style="color: #2980b9;">{{ $users->where('role', 'employee')->count() }}</div>
                <div class="label"><i class="fas fa-user-tie me-1"></i> الموظفين</div>
            </div>
            <div class="stat-card">
                <div class="number" style="color: #27ae60;">{{ $users->where('role', 'user')->count() }}</div>
                <div class="label"><i class="fas fa-user me-1"></i> المستخدمين</div>
            </div>
        </div>

        {{-- ===== جدول المستخدمين ===== --}}
        <div class="table-wrapper" data-aos="fade-up" data-aos-delay="100">
            <div class="table-header">
                <h5>
                    <i class="fas fa-list"></i>
                    قائمة المستخدمين
                    <span class="count">({{ $users->total() }})</span>
                </h5>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <input type="text" id="searchUser" class="form-control" style="border-radius: 50px; padding: 6px 16px; font-size: 13px; border: 1px solid #eee; width: 200px;" placeholder="🔍 بحث عن مستخدم...">
                </div>
            </div>

            @if($users->count() > 0)
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>المستخدم</th>
                                <th>الدور</th>
                                <th>مستوى الأمان</th>
                                <th>Trust Score</th>
                                <th style="text-align: center;">التذاكر</th>
                                <th style="text-align: center;">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            @foreach($users as $index => $user)
                            <tr style="animation-delay: {{ $index * 0.03 }}s;" data-user-id="{{ $user->id }}">
                                <td style="font-weight: 600; color: #888;">#{{ $user->id }}</td>
                                <td>
                                    <div class="user-cell">
                                        <div class="avatar
                                            @if($user->role == 'admin') admin
                                            @elseif($user->role == 'employee') employee
                                            @else user
                                            @endif">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                        <div class="info">
                                            <div class="name">{{ $user->name }}</div>
                                            <div class="email">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-role
                                        @if($user->role == 'admin') admin
                                        @elseif($user->role == 'employee') employee
                                        @else user
                                        @endif">
                                        @if($user->role == 'admin') 👑 أدمن
                                        @elseif($user->role == 'employee') 🧑‍💼 موظف
                                        @else 👤 مستخدم
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <span class="badge-security
                                        @if($user->security_level == 'high') high
                                        @elseif($user->security_level == 'medium') medium
                                        @else low
                                        @endif">
                                        @if($user->security_level == 'high') 🔒 عالي
                                        @elseif($user->security_level == 'medium') 🟡 متوسط
                                        @else 🟢 منخفض
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    @php
                                        // حساب Trust Score للمستخدم
                                        $trustScore = 100;
                                        $lastSecurity = $user->securityLogs()->latest()->first();
                                        if ($lastSecurity) {
                                            $trustScore = $lastSecurity->risk_score ?? 100;
                                        }
                                        $scoreClass = $trustScore >= 70 ? 'high' : ($trustScore >= 50 ? 'medium' : ($trustScore >= 30 ? 'low' : 'critical'));
                                    @endphp
                                    <span class="trust-score {{ $scoreClass }}">
                                        {{ $trustScore }}%
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <span style="font-weight: 700; color: #c0392b;">{{ $user->tickets_count ?? 0 }}</span>
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: flex; gap: 6px; justify-content: center; flex-wrap: wrap;">
                                        <button onclick="showUserDetails({{ $user->id }})" class="btn-action primary" title="عرض التفاصيل">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        @if(auth()->id() != $user->id)
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action danger" title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $users->links() }}
                </div>
            @else
                <div class="empty-state">
                    <div class="icon">👥</div>
                    <p>لا يوجد مستخدمين</p>
                </div>
            @endif
        </div>

    </div>
</div>

{{-- ===== مودال تفاصيل المستخدم ===== --}}
<div class="modal fade user-modal" id="userDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="modalUserName">
                        <i class="fas fa-user me-2"></i> تفاصيل المستخدم
                    </h5>
                    <span style="font-size: 13px; opacity: 0.5;" id="modalUserEmail"></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <div class="text-center py-4">
                    <span class="loading-spinner"></span>
                    <p style="color: #888; margin-top: 10px;">جاري تحميل البيانات...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // ===== البحث عن المستخدمين =====
    document.getElementById('searchUser')?.addEventListener('keyup', function() {
        const search = this.value.toLowerCase();
        const rows = document.querySelectorAll('#usersTableBody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(search) ? '' : 'none';
        });
    });

    // ===== عرض تفاصيل المستخدم =====
    function showUserDetails(userId) {
        const modal = new bootstrap.Modal(document.getElementById('userDetailsModal'));
        const body = document.getElementById('modalBody');

        body.innerHTML = `
            <div class="text-center py-4">
                <span class="loading-spinner"></span>
                <p style="color: #888; margin-top: 10px;">جاري تحميل البيانات...</p>
            </div>
        `;

        modal.show();

        // ===== جلب بيانات المستخدم =====
        fetch(`/admin/users/${userId}/details`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Data received:', data);

                if (data.success) {
                    const user = data.user;
                    document.getElementById('modalUserName').textContent = user.name;
                    document.getElementById('modalUserEmail').textContent = user.email;

                    const securityLevel = user.security_level == 'high' ? '🔒 عالي' :
                                         (user.security_level == 'medium' ? '🟡 متوسط' : '🟢 منخفض');
                    const roleEmoji = user.role == 'admin' ? '👑' :
                                     (user.role == 'employee' ? '🧑‍💼' : '👤');

                    const trustColor = user.trust_score >= 70 ? '#27ae60' :
                                      (user.trust_score >= 50 ? '#f39c12' :
                                      (user.trust_score >= 30 ? '#e67e22' : '#e74c3c'));

                    body.innerHTML = `
                        <div class="row g-3">
                            {{-- ===== المعلومات الشخصية ===== --}}
                            <div class="col-md-6">
                                <div style="background: #f8f6f4; border-radius: 16px; padding: 18px;">
                                    <h6 class="fw-bold mb-3" style="color: #2d2d2d;">
                                        <i class="fas fa-id-card me-2" style="color: #c0392b;"></i>
                                        المعلومات الشخصية
                                    </h6>
                                    <div class="detail-row">
                                        <span class="label">الاسم</span>
                                        <span class="value">${user.name}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">البريد الإلكتروني</span>
                                        <span class="value">${user.email}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">رقم الهاتف</span>
                                        <span class="value">${user.phone || 'غير مسجل'}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">الدور</span>
                                        <span class="value">${roleEmoji} ${user.role}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">مستوى الأمان</span>
                                        <span class="value">${securityLevel}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">حالة البريد</span>
                                        <span class="value">${user.email_verified_at ? '✅ مؤكد' : '❌ غير مؤكد'}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">تاريخ التسجيل</span>
                                        <span class="value">${new Date(user.created_at).toLocaleDateString('ar-EG')}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- ===== الأمان والنشاط ===== --}}
                            <div class="col-md-6">
                                <div style="background: #f8f6f4; border-radius: 16px; padding: 18px;">
                                    <h6 class="fw-bold mb-3" style="color: #2d2d2d;">
                                        <i class="fas fa-shield-alt me-2" style="color: #c0392b;"></i>
                                        الأمان والنشاط
                                    </h6>
                                    <div class="detail-row">
                                        <span class="label">Trust Score</span>
                                        <span class="value" style="color: ${trustColor}; font-weight: 700;">
                                            ${user.trust_score}%
                                        </span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">عدد التذاكر</span>
                                        <span class="value">${user.tickets_count || 0}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">السجلات الأمنية</span>
                                        <span class="value">${user.security_logs_count || 0}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">آخر نشاط</span>
                                        <span class="value">${user.last_activity ? new Date(user.last_activity).toLocaleString('ar-EG') : 'لا يوجد'}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">آخر IP</span>
                                        <span class="value">${user.last_ip || 'غير معروف'}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="label">الجهاز</span>
                                        <span class="value">${user.last_device || 'غير معروف'}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- ===== آخر الأنشطة ===== --}}
                            <div class="col-12">
                                <div style="background: #f8f6f4; border-radius: 16px; padding: 18px;">
                                    <h6 class="fw-bold mb-3" style="color: #2d2d2d;">
                                        <i class="fas fa-clock me-2" style="color: #f39c12;"></i>
                                        آخر الأنشطة
                                    </h6>
                                    ${user.recent_activities && user.recent_activities.length > 0 ?
                                        user.recent_activities.map(a => `
                                            <div class="activity-item">
                                                <span class="action">${a.action || 'زيارة صفحة'}</span>
                                                <span class="time">${new Date(a.created_at).toLocaleString('ar-EG')}</span>
                                            </div>
                                        `).join('') :
                                        '<p style="color: #aaa; text-align: center; padding: 20px 0;">لا توجد أنشطة مسجلة</p>'
                                    }
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    body.innerHTML = `
                        <div class="text-center py-4" style="color: #e74c3c;">
                            <div style="font-size: 40px;">❌</div>
                            <p>${data.message || 'حدث خطأ في تحميل البيانات'}</p>
                            <button onclick="showUserDetails(${userId})" class="btn btn-cyber btn-sm mt-2">
                                <i class="fas fa-redo me-1"></i> إعادة المحاولة
                            </button>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                body.innerHTML = `
                    <div class="text-center py-4" style="color: #e74c3c;">
                        <div style="font-size: 40px;">⚠️</div>
                        <p>حدث خطأ في الاتصال: ${error.message}</p>
                        <button onclick="showUserDetails(${userId})" class="btn btn-cyber btn-sm mt-2">
                            <i class="fas fa-redo me-1"></i> إعادة المحاولة
                        </button>
                    </div>
                `;
            });
    }
</script>
@endsection
