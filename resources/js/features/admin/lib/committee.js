export const createEmptyCommitteeForm = () => ({
    nama: "",
    tanggalBuka: "",
    tanggalTutup: "",
    divisi: [""],
});

const toDateInputValue = (value) => {
    if (!value) return "";
    return String(value).slice(0, 10);
};

export const committeeToFormState = (committee) => ({
    nama: committee.nama ?? "",
    tanggalBuka: toDateInputValue(committee.tanggalBuka),
    tanggalTutup: toDateInputValue(committee.tanggalTutup),
    divisi: (committee.divisis ?? []).map((divisi) => divisi.nama_divisi),
});

export const buildCommitteePayload = (form) => {
    const cleanDivisi = form.divisi.filter((divisi) => divisi.trim() !== "");

    return {
        payload: {
            nama: form.nama,
            tanggalBuka: form.tanggalBuka,
            tanggalTutup: form.tanggalTutup,
            divisi: cleanDivisi,
        },
        cleanDivisi,
    };
};
