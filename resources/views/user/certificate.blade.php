@extends('layouts.dashboard')

@section('page-title', 'Sertifikat Saya')
@section('page-description', 'Koleksi sertifikat yang telah Anda dapatkan')

@section('dashboard-content')
<div class="space-y-8">
    <div class="grid lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 text-center hover-lift">
            <div class="w-16 h-16 bg-gradient-to-r from-primary to-secondary rounded-full mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-award text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-primary mb-1">12</h3>
            <p class="text-gray-600 font-medium">Total Sertifikat</p>
        </div>
        
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 text-center hover-lift">
            <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-calendar-check text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-primary mb-1">8</h3>
            <p class="text-gray-600 font-medium">Tahun Ini</p>
        </div>
        
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 text-center hover-lift">
            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-star text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-primary mb-1">5</h3>
            <p class="text-gray-600 font-medium">Sertifikat Unggulan</p>
        </div>
        
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 text-center hover-lift">
            <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-download text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-primary mb-1">847</h3>
            <p class="text-gray-600 font-medium">Total Download</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <h3 class="text-xl font-bold text-primary">Sertifikat Tersedia</h3>
            
            <div class="flex items-center space-x-3">
                <select class="border border-gray-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
                    <option>Semua Kategori</option>
                    <option>Programming</option>
                    <option>Data Science</option>
                    <option>Design</option>
                    <option>Business</option>
                </select>
                
                <select class="border border-gray-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
                    <option>Terbaru</option>
                    <option>Terlama</option>
                    <option>A-Z</option>
                    <option>Z-A</option>
                </select>
                
                <button class="bg-primary text-white px-4 py-2 rounded-xl font-medium hover:bg-secondary transition duration-300 text-sm">
                    <i class="fas fa-download mr-2"></i>Download Semua
                </button>
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @for($i = 1; $i <= 9; $i++)
            <div class="group relative bg-gradient-to-br from-white to-gray-50 rounded-2xl border-2 border-gray-100 hover:border-primary/20 hover:shadow-xl transition-all duration-500 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/5 to-secondary/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                
                <div class="relative p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-primary to-secondary rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas {{ ['fa-code', 'fa-chart-line', 'fa-palette', 'fa-database', 'fa-mobile-alt', 'fa-brain', 'fa-shield-alt', 'fa-cloud', 'fa-robot'][$i-1] }} text-white text-lg"></i>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs font-medium">
                                <i class="fas fa-check mr-1"></i>Selesai
                            </span>
                            @if($i <= 3)
                            <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded-full text-xs font-medium">
                                <i class="fas fa-star mr-1"></i>Unggulan
                            </span>
                            @endif
                        </div>
                    </div>
                    
                    <p class="font-bold text-primary text-lg mb-2 group-hover:text-secondary transition-colors duration-300">
                        {{ [
                            'Advanced Web Development', 
                            'Data Science Mastery', 
                            'UI/UX Design Professional',
                            'Database Administration',
                            'Mobile App Development',
                            'Artificial Intelligence',
                            'Cybersecurity Specialist',
                            'Cloud Computing AWS',
                            'DevOps Engineering'
                        ][$i-1] }}
                    </p>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-user w-4 mr-2 text-secondary"></i>
                            <span>Dr. {{ ['Ahmad Zulfikar', 'Sarah Melati', 'Budi Hartono', 'Maya Sari', 'Rizki Fauzan', 'Nina Putri', 'Andi Rahman', 'Siti Nurhaliza', 'Dedi Kurniawan'][$i-1] }}</span>
                        </div>
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-calendar w-4 mr-2 text-secondary"></i>
                            <span>{{ date('d M Y', strtotime('-' . rand(1, 365) . ' days')) }}</span>
                        </div>
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock w-4 mr-2 text-secondary"></i>
                            <span>{{ [16, 24, 32, 20, 12, 40, 18, 28, 36][$i-1] }} Jam Pelatihan</span>
                        </div>
                        
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-id-card w-4 mr-2 text-secondary"></i>
                            <span class="font-mono">CDC-2024-{{ str_pad($i, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 rounded-xl p-3 mb-4">
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span class="font-medium text-gray-600">Nilai Akhir</span>
                            <span class="font-bold text-primary">{{ rand(85, 98) }}/100</span>
                        </div>
                        <div class="flex space-x-1">
                            @for($j = 1; $j <= 5; $j++)
                            <div class="flex-1 h-1.5 bg-{{ $j <= 4 ? 'primary' : 'gray-200' }} rounded-full"></div>
                            @endfor
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Grade: {{ ['A', 'A', 'A-', 'A', 'A-', 'A', 'A', 'A-', 'A'][$i-1] }}</p>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button class="flex-1 bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-xl font-semibold hover:shadow-lg transition-all duration-300 hover:scale-[1.02] group-hover:from-secondary group-hover:to-primary">
                            <i class="fas fa-download mr-2"></i>Download PDF
                        </button>
                        
                        <button class="w-12 h-12 border-2 border-gray-200 rounded-xl flex items-center justify-center hover:border-primary hover:text-primary transition-all duration-300 group-hover:border-secondary group-hover:text-secondary">
                            <i class="fas fa-share-alt"></i>
                        </button>
                        
                        <button class="w-12 h-12 border-2 border-gray-200 rounded-xl flex items-center justify-center hover:border-primary hover:text-primary transition-all duration-300 group-hover:border-secondary group-hover:text-secondary">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-external-link-alt text-primary text-xs"></i>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-xl font-bold text-primary mb-6">Statistik Pencapaian</h3>
            
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-code text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-primary">Programming</p>
                            <p class="text-sm text-gray-500">4 sertifikat</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-16 bg-gray-200 rounded-full h-2 mb-1">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 80%"></div>
                        </div>
                        <span class="text-xs text-gray-600">80%</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-line text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-primary">Data Science</p>
                            <p class="text-sm text-gray-500">3 sertifikat</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-16 bg-gray-200 rounded-full h-2 mb-1">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 60%"></div>
                        </div>
                        <span class="text-xs text-gray-600">60%</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-palette text-purple-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-primary">Design</p>
                            <p class="text-sm text-gray-500">2 sertifikat</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-16 bg-gray-200 rounded-full h-2 mb-1">
                            <div class="bg-purple-500 h-2 rounded-full" style="width: 40%"></div>
                        </div>
                        <span class="text-xs text-gray-600">40%</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-briefcase text-orange-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-primary">Business</p>
                            <p class="text-sm text-gray-500">3 sertifikat</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="w-16 bg-gray-200 rounded-full h-2 mb-1">
                            <div class="bg-orange-500 h-2 rounded-full" style="width: 60%"></div>
                        </div>
                        <span class="text-xs text-gray-600">60%</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-xl font-bold text-primary mb-6">Sertifikat Terbaru</h3>
            
            <div class="space-y-4">
                @for($i = 1; $i <= 4; $i++)
                <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-xl hover:bg-accent/20 transition-all duration-300">
                    <div class="w-12 h-12 gradient-bg rounded-xl flex items-center justify-center shadow-md">
                        <i class="fas {{ ['fa-award', 'fa-certificate', 'fa-medal', 'fa-trophy'][$i-1] }} text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-primary">{{ ['Advanced React Development', 'Machine Learning Specialist', 'UI/UX Design Professional', 'Digital Marketing Expert'][$i-1] }}</p>
                        <p class="text-sm text-gray-600">{{ date('d M Y', strtotime('-' . ($i * 15) . ' days')) }}</p>
                    </div>
                    <button class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center hover:bg-primary hover:text-white transition-all duration-300">
                        <i class="fas fa-download text-sm"></i>
                    </button>
                </div>
                @endfor
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-r from-primary to-secondary rounded-2xl p-8 text-white">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <div>
                <h3 class="text-2xl font-bold mb-4">Bagikan Pencapaian Anda!</h3>
                <p class="text-white/90 mb-6">Tunjukkan kepada dunia kemampuan dan sertifikat yang telah Anda raih melalui ITERA Career Development Center.</p>
                
                <div class="flex space-x-3">
                    <button class="bg-white/20 backdrop-blur-sm text-white px-6 py-3 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300 flex items-center">
                        <i class="fab fa-linkedin mr-2"></i>LinkedIn
                    </button>
                    <button class="bg-white/20 backdrop-blur-sm text-white px-6 py-3 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300 flex items-center">
                        <i class="fab fa-twitter mr-2"></i>Twitter
                    </button>
                    <button class="bg-white/20 backdrop-blur-sm text-white px-6 py-3 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300 flex items-center">
                        <i class="fas fa-copy mr-2"></i>Copy Link
                    </button>
                </div>
            </div>
            
            <div class="text-center">
                <div class="w-32 h-32 bg-white/10 backdrop-blur-sm rounded-full mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-share-alt text-4xl text-white/80"></i>
                </div>
                <p class="text-white/80 text-sm">Banggakan pencapaian Anda dan inspirasi orang lain untuk belajar</p>
            </div>
        </div>
    </div>
</div>
@endsection