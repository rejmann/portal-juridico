type Classe = {
    descricao: string
}

type Situacao = {
    descricao: string
    badge: string
}

type MovimentacaoTipo = {
    descricao: string
}

type Movimentacao = {
    descricao: string
    tipo: MovimentacaoTipo
    dataMovimentacao: string
}

export type Processo = {
    numero: string
    favorito: boolean
    classe: Classe
    partes: string
    situacao: Situacao
    dataDistribuicao: string
    dataUltimaMovimentacao: string
    movimentacoes: Movimentacao[]
}
