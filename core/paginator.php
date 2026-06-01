<?php

declare(strict_types=1);

class Paginator
{
    private int $totalItems;
    private int $perPage;
    private int $currentPage;
    private int $totalPages;

    public function __construct(int $totalItems, int $perPage, int $currentPage)
    {
        $this->totalItems = $totalItems;
        $this->perPage    = $perPage;

        $this->totalPages = max(1, (int) ceil($totalItems / $perPage));

        $this->currentPage = min($this->totalPages, max(1, $currentPage));
    }

    public function offset(): int
    {
        return ($this->currentPage - 1) * $this->perPage;
    }

    public function getCurrentPage(): int
    {
        return $this->currentPage;
    }

    public function getTotalPages(): int
    {
        return $this->totalPages;
    }

    public function hasPrev(): bool
    {
        return $this->currentPage > 1;
    }

    public function hasNext(): bool
    {
        return $this->currentPage < $this->totalPages;
    }

    public function getPrevPage(): int
    {
        return $this->currentPage - 1;
    }

    public function getNextPage(): int
    {
        return $this->currentPage + 1;
    }

    public function renderLinks(string $pageModule): string
    {
        if ($this->totalPages <= 1) {
            return '';
        }

        $urlParams = $_GET;
        $urlParams['page'] = $pageModule;

        $html = '<ul class="pagination pagination-sm m-0 float-sm-right">';

        if ($this->hasPrev()) {
            $urlParams['p'] = $this->getPrevPage();
            $url = BASE_URL . '?' . http_build_query($urlParams);
            $html .= '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">&laquo;</a></li>';
        } else {
            $html .= '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
        }

        for ($i = 1; $i <= $this->totalPages; $i++) {
            $urlParams['p'] = $i;
            $url = BASE_URL . '?' . http_build_query($urlParams);

            if ($i === $this->currentPage) {
                $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
            } else {
                $html .= '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">' . $i . '</a></li>';
            }
        }

        if ($this->hasNext()) {
            $urlParams['p'] = $this->getNextPage();
            $url = BASE_URL . '?' . http_build_query($urlParams);
            $html .= '<li class="page-item"><a class="page-link" href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">&raquo;</a></li>';
        } else {
            $html .= '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';
        }

        $html .= '</ul>';
        return $html;
    }
}
