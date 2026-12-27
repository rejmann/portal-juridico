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

export type ProcessoNumero = {
    numero: string
}

export type Processo = ProcessoNumero & {
    favorito: boolean
    classe: Classe
    partes: string
    situacao: Situacao
    dataDistribuicao: string
    ultimaMovimentacao: Movimentacao | null
}

export type ProcessoDetalhado = Processo & {
    dataUltimaMovimentacao: string
    movimentacoes: Movimentacao[]
}
