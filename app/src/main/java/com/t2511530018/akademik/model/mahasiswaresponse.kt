package com.t2511530018.akademik.model

import com.google.gson.annotations.SerializedName

data class MahasiswaResponse(
    @SerializedName("status")
    val status: Boolean,

    @SerializedName("message")
    val message: String? = null,

    @SerializedName("data")
    val data: List<Mahasiswa> = emptyList()
)

// Untuk GET by ID: data = object tunggal, bukan list
data class MahasiswaDetailResponse(
    @SerializedName("status")
    val status: Boolean,

    @SerializedName("message")
    val message: String? = null,

    @SerializedName("data")
    val data: Mahasiswa? = null
)

data class Mahasiswa(
    @SerializedName("id")
    val id: String,

    @SerializedName("nim")
    val nim: String,

    @SerializedName("nama")
    val nama: String,

    @SerializedName("jurusan")
    val jurusan: String
)
// Untuk POST/PUT/DELETE: data nullable (POST berisi {"id"}, PUT/DELETE null)
data class MahasiswaPostResponse(
    @SerializedName("status") val status: Boolean,
    @SerializedName("message") val message: String? = null,
    @SerializedName("data") val data: PostId? = null
)

data class PostId(
    @SerializedName("id") val id: String? = null
)
