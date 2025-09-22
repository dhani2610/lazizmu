// $(document).ready(function () {
//     $(".tab-data-donasi").on("click", function (e) {
//         e.preventDefault(); // Mencegah reload jika tombol berupa <a>

//         var id_kategori = $(this).data("kategori");
//         console.log("ID Kategori:", id_kategori); // Debug

//         $.ajax({
//             url: "/home/show", // Buat route yang menangani filter donasi
//             method: "GET",
//             data: {
//                 action_task: "donasi-value-tab",
//                 id_kategori: id_kategori,
//             },
//             success: function (response) {
//                 console.log("Response:", response); // Debug

//                 var content = "";

//                 if (response.donasi_data && response.donasi_data.length > 0) {
//                     $.each(response.donasi_data, function (index, item) {
//                         content += `
//                             <div class="col-md-4 mb-4">
//                                 <div class="card">
//                                     <img style="min-height: 10px" src="/storage/${item.file_path}" class="card-img-top" alt="${item.nama}">
//                                     <div class="card-body">
//                                         <h5 class="card-title">${item.nama}</h5>
//                                         <p class="card-text">${item.deskripsi}</p>
//                                     </div>
//                                 </div>
//                             </div>
//                         `;
//                     });
//                 } else {
//                     content = '<p class="text-center">Belum ada donasi untuk kategori ini</p>';
//                 }

//                 $("#donasi-data").html(content);
//             },
//             error: function (xhr, status, error) {
//                 console.error("AJAX Error:", status, error);
//                 alert("Gagal mengambil data!");
//             },
//         });
//     });
// });
